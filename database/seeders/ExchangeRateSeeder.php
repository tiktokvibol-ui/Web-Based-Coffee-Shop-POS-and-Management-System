<?php

namespace Database\Seeders;

use App\Models\ExchangeRate;
use Illuminate\Database\Seeder;

class ExchangeRateSeeder extends Seeder
{
    public function run(): void
    {
        ExchangeRate::firstOrCreate(
            [
                'base_currency_id' => 1,   // USD
                'target_currency_id' => 2, // KHR
            ],
            [
                'rate' => 4100,
                'effective_at' => now(),
                'is_active' => true,
            ]
        );
    }
}
