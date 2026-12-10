<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Database\Seeder;

class ProductVariantSeeder extends Seeder
{
    public function run(): void
    {
        $variants = [
            'COF001' => [
                ['name' => 'Small', 'sku' => 'COF001-S', 'price' => 1.50],
                ['name' => 'Medium', 'sku' => 'COF001-M', 'price' => 2.00],
                ['name' => 'Large', 'sku' => 'COF001-L', 'price' => 2.50],
            ],

            'COF002' => [
                ['name' => 'Small', 'sku' => 'COF002-S', 'price' => 2.00],
                ['name' => 'Medium', 'sku' => 'COF002-M', 'price' => 2.50],
                ['name' => 'Large', 'sku' => 'COF002-L', 'price' => 3.00],
            ],

            'COF003' => [
                ['name' => 'Small', 'sku' => 'COF003-S', 'price' => 2.00],
                ['name' => 'Medium', 'sku' => 'COF003-M', 'price' => 2.50],
                ['name' => 'Large', 'sku' => 'COF003-L', 'price' => 3.00],
            ],

            'TEA001' => [
                ['name' => 'Small', 'sku' => 'TEA001-S', 'price' => 1.50],
                ['name' => 'Medium', 'sku' => 'TEA001-M', 'price' => 2.00],
                ['name' => 'Large', 'sku' => 'TEA001-L', 'price' => 2.50],
            ],

            'SMO001' => [
                ['name' => 'Medium', 'sku' => 'SMO001-M', 'price' => 2.50],
                ['name' => 'Large', 'sku' => 'SMO001-L', 'price' => 3.00],
            ],

            'BAK001' => [
                ['name' => 'Regular', 'sku' => 'BAK001-R', 'price' => 1.50],
            ],
        ];

        foreach ($variants as $productCode => $productVariants) {
            $product = Product::where('product_code', $productCode)
                ->firstOrFail();

            foreach ($productVariants as $variant) {
                ProductVariant::updateOrCreate(
                    [
                        'product_id' => $product->id,
                        'name' => $variant['name'],
                    ],
                    [
                        'sku' => $variant['sku'],
                        'price' => $variant['price'],
                        'is_available' => true,
                    ]
                );
            }
        }
    }
}