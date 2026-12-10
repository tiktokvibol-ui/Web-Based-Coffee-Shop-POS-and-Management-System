<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Currency extends Model
{
    protected $fillable = [
        'code',
        'name',
        'symbol',
        'decimal_places',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'decimal_places' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function baseExchangeRates(): HasMany
    {
        return $this->hasMany(
            ExchangeRate::class,
            'base_currency_id'
        );
    }

    public function targetExchangeRates(): HasMany
    {
        return $this->hasMany(
            ExchangeRate::class,
            'target_currency_id'
        );
    }
}
