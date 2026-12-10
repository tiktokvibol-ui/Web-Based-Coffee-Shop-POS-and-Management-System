<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();

            $table->string('order_number')->unique();

            // Dine-in or takeaway
            $table->string('order_type', 20);

            // Pending, preparing, ready, completed, cancelled
            $table->string('status', 20)->default('pending');

            // Employee who handles the order
            $table->foreignId('employee_id')
                ->nullable()
                ->constrained('employees')
                ->nullOnDelete();

            // Currency used for this order
            $table->foreignId('currency_id')
                ->constrained('currencies')
                ->restrictOnDelete();

            // Exchange rate snapshot at order time
            $table->decimal('exchange_rate', 18, 6)->default(1);

            // Monetary amounts
            $table->decimal('subtotal', 12, 2)->default(0);
            $table->decimal('discount_amount', 12, 2)->default(0);
            $table->decimal('tax_amount', 12, 2)->default(0);
            $table->decimal('total_amount', 12, 2)->default(0);

            $table->text('notes')->nullable();

            $table->timestamps();

            $table->index(['status', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};