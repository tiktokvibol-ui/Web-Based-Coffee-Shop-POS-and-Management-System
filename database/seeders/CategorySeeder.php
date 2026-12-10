<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Coffee',
                'description' => 'Hot and iced coffee beverages',
            ],
            [
                'name' => 'Tea',
                'description' => 'Tea and milk tea beverages',
            ],
            [
                'name' => 'Smoothies',
                'description' => 'Fruit smoothies and blended drinks',
            ],
            [
                'name' => 'Bakery',
                'description' => 'Bread, cakes, and pastries',
            ],
            [
                'name' => 'Food',
                'description' => 'Snacks and meals',
            ],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(
                ['name' => $category['name']],
                [
                    'description' => $category['description'],
                    'is_active' => true,
                ]
            );
        }
    }
}
