
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Repair orders table.
        Schema::table('orders', function (Blueprint $table) {
            $table->string('order_number')->unique();
            $table->string('order_type', 20);
            $table->string('status', 20)->default('pending');

            $table->foreignId('employee_id')
                ->nullable()
                ->constrained('employees')
                ->nullOnDelete();

            $table->foreignId('currency_id')
                ->constrained('currencies')
                ->restrictOnDelete();

            $table->decimal('exchange_rate', 18, 6)->default(1);
            $table->decimal('subtotal', 12, 2)->default(0);
            $table->decimal('discount_amount', 12, 2)->default(0);
            $table->decimal('tax_amount', 12, 2)->default(0);
            $table->decimal('total_amount', 12, 2)->default(0);

            $table->text('notes')->nullable();

            $table->index(['status', 'created_at']);
        });

        // Repair order_items table.
        Schema::table('order_items', function (Blueprint $table) {
            $table->foreignId('order_id')
                ->constrained('orders')
                ->cascadeOnDelete();

            $table->foreignId('product_id')
                ->nullable()
                ->constrained('products')
                ->nullOnDelete();

            $table->foreignId('product_variant_id')
                ->nullable()
                ->constrained('product_variants')
                ->nullOnDelete();

            $table->string('product_name');
            $table->string('variant_name')->nullable();

            $table->decimal('unit_price', 12, 2);
            $table->integer('quantity');
            $table->decimal('subtotal', 12, 2)->default(0);

            $table->text('notes')->nullable();
        });

        // Repair order_item_modifiers table.
        Schema::table('order_item_modifiers', function (Blueprint $table) {
            $table->foreignId('order_item_id')
                ->constrained('order_items')
                ->cascadeOnDelete();

            $table->foreignId('modifier_id')
                ->nullable()
                ->constrained('modifiers')
                ->nullOnDelete();

            $table->string('modifier_name');
            $table->decimal('extra_price', 12, 2)->default(0);
        });
    }

    public function down(): void
    {
        Schema::table('order_item_modifiers', function (Blueprint $table) {
            $table->dropForeign(['order_item_id']);
            $table->dropForeign(['modifier_id']);
            $table->dropColumn([
                'order_item_id',
                'modifier_id',
                'modifier_name',
                'extra_price',
            ]);
        });

        Schema::table('order_items', function (Blueprint $table) {
            $table->dropForeign(['order_id']);
            $table->dropForeign(['product_id']);
            $table->dropForeign(['product_variant_id']);
            $table->dropColumn([
                'order_id',
                'product_id',
                'product_variant_id',
                'product_name',
                'variant_name',
                'unit_price',
                'quantity',
                'subtotal',
                'notes',
            ]);
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->dropForeign(['employee_id']);
            $table->dropForeign(['currency_id']);
            $table->dropUnique(['order_number']);
            $table->dropIndex(['status', 'created_at']);

            $table->dropColumn([
                'order_number',
                'order_type',
                'status',
                'employee_id',
                'currency_id',
                'exchange_rate',
                'subtotal',
                'discount_amount',
                'tax_amount',
                'total_amount',
                'notes',
            ]);
        });
    }
};
