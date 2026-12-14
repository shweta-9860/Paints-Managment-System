<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stock_count_items', function (Blueprint $table) {
            $table->id();

            $table->foreignId('stock_count_id')
                ->constrained('stock_counts')
                ->cascadeOnDelete();

            $table->foreignId('inventory_id')
                ->constrained('inventories')
                ->cascadeOnDelete();

            $table->decimal('system_quantity', 15, 3);
            $table->decimal('physical_quantity', 15, 3)->nullable();

            $table->decimal('variance', 15, 3)->default(0);

            $table->text('notes')->nullable();

            $table->timestamps();

            $table->unique(
                ['stock_count_id', 'inventory_id'],
                'stock_count_inventory_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stock_count_items');
    }
};