<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get categories to associate products
        $categories = Category::all();

        if ($categories->isEmpty()) {
            // Create some categories if none exist
            $this->command->warn('No categories found. Please run CategoriesSeeder first.');
            return;
        }

        // Get primary categories for product assignment
        $primaryCategories = $categories->where('parent_id', null);

        // Create products for each primary category
        foreach ($primaryCategories as $category) {
            $productCount = fake()->numberBetween(5, 15);

            for ($i = 0; $i < $productCount; $i++) {
                Product::factory()->create([
                    'category_id' => $category->id,
                    'category' => strtolower($category->name),
                ]);
            }
        }

        // Create some products without category association
        Product::factory()->count(10)->create();
    }
}

