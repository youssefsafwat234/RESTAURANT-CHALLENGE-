<?php

namespace App\Services;

use App\Contracts\Repositories\OrderRepositoryInterface;
use App\Contracts\Repositories\ProductRepositoryInterface;
use App\DTOs\OrderDTO;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class OrderService
{
    public function __construct(
        private OrderRepositoryInterface   $orderRepository,
        private ProductRepositoryInterface $productRepository
    )
    {
    }

    /**
     * Get all orders with pagination.
     *
     * @param int $perPage
     * @return LengthAwarePaginator
     */
    public function getAllOrders(int $perPage = 15): LengthAwarePaginator
    {
        return $this->orderRepository->getWithItemsAndProducts($perPage);
    }

    /**
     * Get order by ID.
     *
     * @param int $id
     * @return Order
     */
    public function getOrderById(int|string $id): Order
    {
        return $this->orderRepository->findOrFail($id, ['*'], ['items.product', 'branch']);
    }

    /**
     * Create a new order.
     *
     * @param OrderDTO $orderDTO
     * @return Order
     * @throws \Exception
     */
    public function createOrder(OrderDTO $orderDTO): Order
    {
        return DB::transaction(function () use ($orderDTO) {
            // Validate product availability
            $this->validateProductAvailability($orderDTO->getItems());

            // Calculate order totals
            $totals = $this->calculateOrderTotals($orderDTO->getItems());

            // Create order
            $orderData = array_merge($orderDTO->forCreation(), $totals);
            $order = $this->orderRepository->create($orderData);

            // Create order items
            $this->createOrderItems($order, $orderDTO->getItems());

            // Update product availability
            $this->updateProductAvailability($orderDTO->getItems());

            return $order->load(['items.product', 'branch']);
        });
    }

    /**
     * Update an existing order.
     *
     * @param int $id
     * @param OrderDTO $orderDTO
     * @return Order
     */
    public function updateOrder(int|string $id, OrderDTO $orderDTO): Order
    {
        return DB::transaction(function () use ($id, $orderDTO) {
            $order = $this->orderRepository->findOrFail($id);

            // Update order
            return $this->orderRepository->update($id, $orderDTO->forUpdate())->load(['items.product', 'branch']);

        });
    }

    /**
     * Delete an order.
     *
     * @param int $id
     * @return bool
     */
    public function deleteOrder(int|string $id): bool
    {
        return DB::transaction(function () use ($id) {
            $order = $this->orderRepository->findOrFail($id);

            $this->restoreProductAvailability($order);

            return $this->orderRepository->delete($id);

        });
    }


    /**
     * Validate product availability for order items.
     *
     * @param array $items
     * @throws \Exception
     */
    private function validateProductAvailability(array $items): void
    {
        foreach ($items as $item) {
            $product = $this->productRepository->findOrFail($item['product_id']);

            if ($product->available < $item['quantity']) {
                throw new \JsonException(___('insufficient_stock_for_product', ['product' => $product->name]));
            }
        }
    }

    /**
     * Calculate order totals.
     *
     * @param array $items
     * @return array
     */
    private function calculateOrderTotals(array $items): array
    {
        $subtotal = 0;

        foreach ($items as $item) {
            $product = $this->productRepository->findOrFail($item['product_id']);
            $subtotal += $product->price * $item['quantity'];
        }

        $taxRate = 0.1;
        $taxAmount = $subtotal * $taxRate;
        $totalAmount = $subtotal + $taxAmount;

        return [
            'total_amount' => $totalAmount,
            'tax_amount' => $taxAmount,
            'discount_amount' => 0,
        ];
    }

    /**
     * Create order items.
     *
     * @param Order $order
     * @param array $items
     */
    private function createOrderItems(Order $order, array $items): void
    {
        foreach ($items as $item) {
            $product = $this->productRepository->findOrFail($item['product_id']);

            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item['product_id'],
                'quantity' => $item['quantity'],
                'price' => $product->price,
            ]);
        }
    }

    /**
     * Update product availability after order creation.
     *
     * @param array $items
     */
    private function updateProductAvailability(array $items): void
    {
        foreach ($items as $item) {
            $product = $this->productRepository->findOrFail($item['product_id']);
            $newAvailability = $product->available - $item['quantity'];
            $this->productRepository->update($item['product_id'], ['available' => $newAvailability]);
        }
    }

    /**
     * Restore product availability after order deletion.
     *
     * @param Order $order
     */
    private function restoreProductAvailability(Order $order): void
    {
        foreach ($order->items as $item) {
            $product = $this->productRepository->findOrFail($item->product_id);
            $newAvailability = $product->available + $item->quantity;
            $this->productRepository->update($item->product_id, ['available' => $newAvailability]);
        }
    }
}
