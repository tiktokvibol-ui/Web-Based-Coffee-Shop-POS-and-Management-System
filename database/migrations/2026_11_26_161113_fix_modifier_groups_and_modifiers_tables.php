
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Repair modifier_groups table
        Schema::table('modifier_groups', function (Blueprint $table) {
            $table->string('name');

            $table->text('description')->nullable();

            $table->boolean('is_required')->default(false);

            $table->integer('min_selections')->default(0);

            $table->integer('max_selections')->default(1);

            $table->boolean('is_active')->default(true);
        });

        // Repair modifiers table
        Schema::table('modifiers', function (Blueprint $table) {
            $table->foreignId('modifier_group_id')
                ->constrained('modifier_groups')
                ->restrictOnDelete();

            $table->string('name');

            $table->decimal('extra_price', 12, 2)->default(0);

            $table->boolean('is_available')->default(true);

            $table->unique(['modifier_group_id', 'name']);
        });
    }

    public function down(): void
    {
        Schema::table('modifiers', function (Blueprint $table) {
            $table->dropUnique(['modifier_group_id', 'name']);

            $table->dropConstrainedForeignId('modifier_group_id');

            $table->dropColumn([
                'name',
                'extra_price',
                'is_available',
            ]);
        });

        Schema::table('modifier_groups', function (Blueprint $table) {
            $table->dropColumn([
                'name',
                'description',
                'is_required',
                'min_selections',
                'max_selections',
                'is_active',
            ]);
        });
    }
};
