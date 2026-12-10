<?php

namespace Database\Seeders;

use App\Models\Modifier;
use App\Models\ModifierGroup;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ModifierSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Create modifier groups
        $groups = [
            'Sugar Level' => [
                'description' => 'Choose your preferred sugar level',
                'is_required' => true,
                'min_selections' => 1,
                'max_selections' => 1,
            ],

            'Ice Level' => [
                'description' => 'Choose your preferred ice level',
                'is_required' => true,
                'min_selections' => 1,
                'max_selections' => 1,
            ],

            'Extra Toppings' => [
                'description' => 'Add extra toppings to your drink',
                'is_required' => false,
                'min_selections' => 0,
                'max_selections' => 3,
            ],
        ];

        foreach ($groups as $name => $data) {
            ModifierGroup::updateOrCreate(
                ['name' => $name],
                array_merge($data, ['is_active' => true])
            );
        }

        // 2. Create modifier choices
        $modifiers = [
            'Sugar Level' => [
                ['name' => '0% Sugar', 'extra_price' => 0],
                ['name' => '50% Sugar', 'extra_price' => 0],
                ['name' => '100% Sugar', 'extra_price' => 0],
            ],

            'Ice Level' => [
                ['name' => 'No Ice', 'extra_price' => 0],
                ['name' => 'Less Ice', 'extra_price' => 0],
                ['name' => 'Normal Ice', 'extra_price' => 0],
            ],

            'Extra Toppings' => [
                ['name' => 'Extra Pearls', 'extra_price' => 0.50],
                ['name' => 'Pudding', 'extra_price' => 0.50],
                ['name' => 'Extra Espresso Shot', 'extra_price' => 0.75],
            ],
        ];

        foreach ($modifiers as $groupName => $options) {
            $group = ModifierGroup::where('name', $groupName)
                ->firstOrFail();

            foreach ($options as $option) {
                Modifier::updateOrCreate(
                    [
                        'modifier_group_id' => $group->id,
                        'name' => $option['name'],
                    ],
                    [
                        'extra_price' => $option['extra_price'],
                        'is_available' => true,
                    ]
                );
            }
        }

        // 3. Connect modifier groups to products
        $productGroups = [
            'COF001' => ['Ice Level', 'Extra Toppings'],
            'COF002' => ['Sugar Level', 'Ice Level', 'Extra Toppings'],
            'COF003' => ['Sugar Level', 'Ice Level', 'Extra Toppings'],
            'TEA001' => ['Sugar Level', 'Ice Level', 'Extra Toppings'],
            'SMO001' => ['Sugar Level', 'Ice Level'],
        ];

        foreach ($productGroups as $productCode => $groupNames) {
            $product = Product::where('product_code', $productCode)
                ->firstOrFail();

            $groupIds = ModifierGroup::whereIn('name', $groupNames)
                ->pluck('id')
                ->all();

            $product->modifierGroups()->syncWithoutDetaching($groupIds);
        }
    }
}