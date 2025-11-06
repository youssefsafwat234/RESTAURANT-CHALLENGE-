<?php

namespace Database\Seeders;

use App\Enums\OrderStatusEnum;
use App\Models\Branch;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;

class OrdersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $branches = Branch::all();
        $users = User::all();
        $products = Product::where('is_active', true)->where('available', '>', 0)->get();

        if ($branches->isEmpty()) {
            $this->command->warn('No branches found. Please run BranchesSeeder first.');
            return;
        }

        if ($products->isEmpty()) {
            $this->command->warn('No active products found. Please run ProductsSeeder first.');
            return;
        }

        // Create orders
        $orderCount = 50;
        $statuses = OrderStatusEnum::values();

        for ($i = 0; $i < $orderCount; $i++) {
            $branch = $branches->random();
            $user = $users->random();
            $status = fake()->randomElement($statuses);

            $order = Order::factory()->create([
                'branch_id' => $branch->id,
                'user_id' => $user->id,
                'status' => $status,
            ]);

            // Create order items
            $itemCount = fake()->numberBetween(1, 5);
            $selectedProducts = $products->random($itemCount);

            $subtotal = 0;
            foreach ($selectedProducts as $product) {
                $quantity = fake()->numberBetween(1, min(5, $product->available));
                $price = $product->price;

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'quantity' => $quantity,
                    'price' => $price,
                ]);

                $subtotal += $price * $quantity;
            }

            // Calculate order totals
            $taxRate = 0.10; // 10% tax
            $taxAmount = $subtotal * $taxRate;
            $discountAmount = fake()->optional(0.3)->randomFloat(2, 0, $subtotal * 0.1);
            $totalAmount = $subtotal + $taxAmount - ($discountAmount ?? 0);

            $order->update([
                'total_amount' => round($totalAmount, 2),
                'tax_amount' => round($taxAmount, 2),
                'discount_amount' => round($discountAmount ?? 0, 2),
            ]);
        }
    }
}

