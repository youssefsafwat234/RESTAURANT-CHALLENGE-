<?php

namespace App\Http\Controllers\Orders;

use App\DTOs\OrderDTO;
use App\Http\Controllers\Controller;
use App\Http\Requests\Orders\StoreOrderRequest;
use App\Http\Requests\Orders\UpdateOrderRequest;
use App\Http\Resources\Orders\OrderResource;
use App\Services\OrderService;
use App\Support\APIResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function __construct(
        private OrderService $orderService
    ) {}

    /**
     * Display a listing of the orders.
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        $perPage = $request->get('per_page', 15);
        $orders = $this->orderService->getAllOrders($perPage);
        return APIResponse::newInstance()
            ->setDataWithPagination($orders, OrderResource::class)
            ->setStatusOK()
            ->build();
    }

    /**
     * Store a newly created order.
     *
     * @param StoreOrderRequest $request
     * @return JsonResponse
     */
    public function store(StoreOrderRequest $request): JsonResponse
    {
        $orderDTO = OrderDTO::fromRequest($request);
        $order = $this->orderService->createOrder($orderDTO);

        return APIResponse::newInstance()
            ->setMessage(___('Order Created Successfully'))
            ->setData(new OrderResource($order))
            ->setStatus(201)
            ->build();
    }

    /**
     * Display the specified order.
     *
     * @param int|string $id
     * @return JsonResponse
     */
    public function show(int|string $id): JsonResponse
    {
        $order = $this->orderService->getOrderById($id);

        return APIResponse::newInstance()
            ->setData(new OrderResource($order))
            ->setStatusOK()
            ->build();
    }

    /**
     * Update the specified order.
     *
     * @param UpdateOrderRequest $request
     * @param int|string $id
     * @return JsonResponse
     */
    public function update(UpdateOrderRequest $request, int|string $id): JsonResponse
    {
        $orderDTO = OrderDTO::fromRequest($request);
        $order = $this->orderService->updateOrder($id, $orderDTO);

        return APIResponse::newInstance()
            ->setMessage(___('Order Updated Successfully'))
            ->setData(new OrderResource($order))
            ->setStatusOK()
            ->build();
    }

    /**
     * Remove the specified order.
     *
     * @param int|string $id
     * @return JsonResponse
     */
    public function destroy(int|string $id): JsonResponse
    {
        $this->orderService->deleteOrder($id);

        return APIResponse::newInstance()
            ->setMessage(___('Order Deleted Successfully'))
            ->setStatusOK()
            ->build();
    }
}
