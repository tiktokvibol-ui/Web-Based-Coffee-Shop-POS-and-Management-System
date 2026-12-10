<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('modifiers', function (Blueprint $table) {
            $table->id();

            $table->foreignId('modifier_group_id')
                ->constrained('modifier_groups')
                ->restrictOnDelete();

            $table->string('name');

            // Additional price in USD
            $table->decimal('extra_price', 12, 2)->default(0);

            $table->boolean('is_available')->default(true);

            $table->timestamps();

            $table->unique(['modifier_group_id', 'name']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('modifiers');
    }
};