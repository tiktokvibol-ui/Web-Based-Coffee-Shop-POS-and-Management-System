<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Currency;

class CurrencySeeder extends Seeder
{
    public function run(): void
    {
        Currency::updateOrCreate(
            ['code' => 'USD'],
            [
                'name' => 'US Dollar',
                'symbol' => '$',
                'decimal_places' => 2,
                'is_active' => true,
            ]
        );

        Currency::updateOrCreate(
            ['code' => 'KHR'],
            [
                'name' => 'Cambodian Riel',
                'symbol' => '៛',
                'decimal_places' => 0,
                'is_active' => true,
            ]
        );
    }
}
