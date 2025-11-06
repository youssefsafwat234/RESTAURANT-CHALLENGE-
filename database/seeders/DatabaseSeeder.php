<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Seed base test user
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        // Seed demo data: categories first (needed by products), then branches, then products, then users, then orders
        $this->call([
            CategoriesSeeder::class,
            BranchesSeeder::class,
            UsersSeeder::class,
            ProductsSeeder::class,
            OrdersSeeder::class,
            AdminSeeder::class,
        ]);
    }
}
