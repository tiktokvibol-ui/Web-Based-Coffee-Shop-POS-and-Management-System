
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('exchange_rates', function (Blueprint $table) {
            $table->id();

            $table->foreignId('base_currency_id')
                ->constrained('currencies')
                ->restrictOnDelete();

            $table->foreignId('target_currency_id')
                ->constrained('currencies')
                ->restrictOnDelete();

            $table->decimal('rate', 18, 6);

            $table->dateTime('effective_at');

            $table->boolean('is_active')->default(true);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('exchange_rates');
    }
};
