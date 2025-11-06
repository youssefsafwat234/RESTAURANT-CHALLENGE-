<?php

namespace Database\Factories;

use App\Models\Order;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<\App\Models\Order>
 */
class OrderFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var class-string<\Illuminate\Database\Eloquent\Model>
     */
    protected $model = Order::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => 'ORD-' . fake()->unique()->numerify('######'),
            'branch_id' => null, // Will be set in seeder
            'user_id' => null, // Will be set in seeder
            'customer_name' => fake()->name(),
            'customer_email' => fake()->optional()->safeEmail(),
            'customer_phone' => fake()->optional()->phoneNumber(),
            'status' => fake()->randomElement(['pending', 'confirmed', 'preparing', 'ready', 'delivered', 'cancelled']),
            'total_amount' => 0, // Will be calculated from items
            'tax_amount' => 0,
            'discount_amount' => fake()->optional()->randomFloat(2, 0, 10),
            'notes' => fake()->optional()->sentence(),
        ];
    }
}
