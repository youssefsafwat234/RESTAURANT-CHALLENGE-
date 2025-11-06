<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use Illuminate\Support\Str;

class CategoriesSeeder extends Seeder
{
	/**
	 * Run the database seeds.
	 */
	public function run(): void
	{
		$primaryCategories = [
			['name' => 'Burgers', 'description' => 'All types of burgers']
			, ['name' => 'Pizzas', 'description' => 'Pizzas and slices']
			, ['name' => 'Drinks', 'description' => 'Hot and cold beverages']
			, ['name' => 'Desserts', 'description' => 'Cakes, ice cream, and sweets']
		];

		$created = [];
		foreach ($primaryCategories as $index => $cat) {
			$created[$cat['name']] = Category::create([
				'name' => $cat['name'],
				'slug' => Str::slug($cat['name']),
				'description' => $cat['description'],
				'parent_id' => null,
				'is_active' => true,
				'sort_order' => $index,
			]);
		}

		$children = [
			['parent' => 'Burgers', 'name' => 'Beef Burgers']
			, ['parent' => 'Burgers', 'name' => 'Chicken Burgers']
			, ['parent' => 'Pizzas', 'name' => 'Neapolitan']
			, ['parent' => 'Pizzas', 'name' => 'NY Style']
			, ['parent' => 'Drinks', 'name' => 'Hot Drinks']
			, ['parent' => 'Drinks', 'name' => 'Cold Drinks']
			, ['parent' => 'Desserts', 'name' => 'Cakes']
			, ['parent' => 'Desserts', 'name' => 'Ice Cream']
		];

		$order = 0;
		foreach ($children as $child) {
			if (!isset($created[$child['parent']])) {
				continue;
			}
			Category::create([
				'name' => $child['name'],
				'slug' => Str::slug($child['name']),
				'description' => null,
				'parent_id' => $created[$child['parent']]->id,
				'is_active' => true,
				'sort_order' => $order++,
			]);
		}
	}
}


