<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $coffee = Category::where('name', 'Coffee')->firstOrFail();
        $tea = Category::where('name', 'Tea')->firstOrFail();
        $smoothies = Category::where('name', 'Smoothies')->firstOrFail();
        $bakery = Category::where('name', 'Bakery')->firstOrFail();

        $products = [
            [
                'category_id' => $coffee->id,
                'product_code' => 'COF001',
                'name' => 'Americano',
                'description' => 'Espresso with hot water',
            ],
            [
                'category_id' => $coffee->id,
                'product_code' => 'COF002',
                'name' => 'Latte',
                'description' => 'Espresso with steamed milk',
            ],
            [
                'category_id' => $coffee->id,
                'product_code' => 'COF003',
                'name' => 'Cappuccino',
                'description' => 'Espresso with milk foam',
            ],
            [
                'category_id' => $tea->id,
                'product_code' => 'TEA001',
                'name' => 'Milk Tea',
                'description' => 'Classic milk tea',
            ],
            [
                'category_id' => $smoothies->id,
                'product_code' => 'SMO001',
                'name' => 'Strawberry Smoothie',
                'description' => 'Blended strawberry drink',
            ],
            [
                'category_id' => $bakery->id,
                'product_code' => 'BAK001',
                'name' => 'Croissant',
                'description' => 'Buttery French pastry',
            ],
        ];

        foreach ($products as $product) {
            Product::updateOrCreate(
                ['product_code' => $product['product_code']],
                [
                    'category_id' => $product['category_id'],
                    'name' => $product['name'],
                    'description' => $product['description'],
                    'product_type' => 'standard',
                    'is_available' => true,
                ]
            );
        }
    }
}