<?php

namespace Database\Seeders;

use App\Models\Branch;
use Illuminate\Database\Seeder;

class BranchesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create main branches
        $branches = [
            [
                'name' => 'Downtown Branch',
                'address' => '123 Main Street, Downtown, NY 10001',
                'phone' => '+1-555-0101',
                'email' => 'downtown@restaurant.com',
                'manager_name' => 'John Smith',
                'retention_rate' => 85,
                'is_active' => true,
                'opening_time' => '09:00',
                'closing_time' => '22:00',
            ],
            [
                'name' => 'Uptown Branch',
                'address' => '456 Park Avenue, Uptown, NY 10002',
                'phone' => '+1-555-0102',
                'email' => 'uptown@restaurant.com',
                'manager_name' => 'Jane Doe',
                'retention_rate' => 92,
                'is_active' => true,
                'opening_time' => '10:00',
                'closing_time' => '23:00',
            ],
            [
                'name' => 'Westside Branch',
                'address' => '789 Broadway, Westside, NY 10003',
                'phone' => '+1-555-0103',
                'email' => 'westside@restaurant.com',
                'manager_name' => 'Mike Johnson',
                'retention_rate' => 78,
                'is_active' => true,
                'opening_time' => '08:00',
                'closing_time' => '21:00',
            ],
        ];

        foreach ($branches as $branch) {
            Branch::firstOrCreate(
                ['email' => $branch['email']],
                $branch
            );
        }

        // Create additional demo branches using factory
        Branch::factory()->count(10)->create();
    }
}

