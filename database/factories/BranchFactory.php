<?php

namespace Database\Factories;

use App\Models\Branch;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<\App\Models\Product>
 */
class BranchFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var class-string<\Illuminate\Database\Eloquent\Model>
     */
    protected $model = Branch::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $openingTime = fake()->time('H:i');
        $closingTime = fake()->time('H:i');

        // Ensure closing time is after opening time
        while ($closingTime <= $openingTime) {
            $closingTime = fake()->time('H:i');
        }

        return [
            'name' => fake()->company() . ' Branch',
            'address' => fake()->streetAddress() . ', ' . fake()->city() . ', ' . fake()->state() . ' ' . fake()->postcode(),
            'phone' => fake()->phoneNumber(),
            'email' => fake()->unique()->safeEmail(),
            'manager_name' => fake()->name(),
            'retention_rate' => fake()->numberBetween(0, 100),
            'is_active' => fake()->boolean(80), // 80% chance of being active
            'opening_time' => $openingTime,
            'closing_time' => $closingTime,
        ];
    }

    /**
     * Indicate that the branch should be inactive.
     */
    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => false,
        ]);
    }
}
