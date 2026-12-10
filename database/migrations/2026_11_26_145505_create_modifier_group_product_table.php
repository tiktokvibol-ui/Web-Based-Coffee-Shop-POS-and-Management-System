
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('modifier_group_product', function (Blueprint $table) {
            $table->id();

            // Relationship with products table
            $table->foreignId('product_id')
                ->constrained('products')
                ->cascadeOnDelete();

            // Relationship with modifier_groups table
            $table->foreignId('modifier_group_id')
                ->constrained('modifier_groups')
                ->cascadeOnDelete();

            // Prevent duplicate assignments
            $table->unique(['product_id', 'modifier_group_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('modifier_group_product');
    }
};
