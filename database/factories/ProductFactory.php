<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<\App\Models\Product>
 */
class ProductFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var class-string<\Illuminate\Database\Eloquent\Model>
     */
    protected $model = Product::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $price = fake()->randomFloat(2, 5, 50);
        $costPrice = $price * fake()->randomFloat(2, 0.4, 0.7); // 40-70% of price

        return [
            'name' => fake()->words(3, true) . ' ' . fake()->randomElement(['Burger', 'Pizza', 'Pasta', 'Salad', 'Drink', 'Dessert']),
            'description' => fake()->sentence(10),
            'price' => $price,
            'cost_price' => $costPrice,
            'available' => fake()->numberBetween(0, 100),
            'category_id' => null, // Will be set in seeder
            'category' => fake()->randomElement(['burgers', 'pizzas', 'drinks', 'desserts']),
            'image_url' => fake()->optional()->imageUrl(640, 480, 'food'),
            'is_active' => fake()->boolean(85),
            'preparation_time' => fake()->numberBetween(5, 30),
        ];
    }

    /**
     * Indicate that the product should be inactive.
     */
    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => false,
        ]);
    }
}
