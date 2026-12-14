<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ExpenseCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Shop Rent',
                'slug' => 'shop-rent',
                'description' => 'Shop or office rent',
            ],
            [
                'name' => 'Electricity',
                'slug' => 'electricity',
                'description' => 'Electricity bills',
            ],
            [
                'name' => 'Water Bill',
                'slug' => 'water-bill',
                'description' => 'Water charges',
            ],
            [
                'name' => 'Internet & Telephone',
                'slug' => 'internet-telephone',
                'description' => 'Internet and telephone expenses',
            ],
            [
                'name' => 'Staff Salary',
                'slug' => 'staff-salary',
                'description' => 'Staff salary and wages',
            ],
            [
                'name' => 'Transport & Delivery',
                'slug' => 'transport-delivery',
                'description' => 'Transport and delivery charges',
            ],
            [
                'name' => 'Maintenance & Repair',
                'slug' => 'maintenance-repair',
                'description' => 'Shop equipment and maintenance',
            ],
            [
                'name' => 'Office Supplies',
                'slug' => 'office-supplies',
                'description' => 'Stationery and office supplies',
            ],
            [
                'name' => 'Tea & Refreshments',
                'slug' => 'tea-refreshments',
                'description' => 'Tea, snacks and refreshments',
            ],
            [
                'name' => 'Marketing & Advertising',
                'slug' => 'marketing-advertising',
                'description' => 'Marketing and advertising costs',
            ],
            [
                'name' => 'Bank Charges',
                'slug' => 'bank-charges',
                'description' => 'Bank and transaction charges',
            ],
            [
                'name' => 'Miscellaneous',
                'slug' => 'miscellaneous',
                'description' => 'Other business expenses',
            ],
        ];

        foreach ($categories as $category) {
            DB::table('expense_categories')->updateOrInsert(
                ['slug' => $category['slug']],
                [
                    'name' => $category['name'],
                    'description' => $category['description'],
                    'is_active' => true,
                    'updated_at' => now(),
                    'created_at' => now(),
                ]
            );
        }
    }
}
