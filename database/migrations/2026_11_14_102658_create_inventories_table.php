<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inventories', function (Blueprint $table) {
            $table->id();

            $table->foreignId('product_id')
                ->constrained('products')
                ->cascadeOnDelete();

            $table->foreignId('product_variant_id')
                ->nullable()
                ->constrained('product_variants')
                ->nullOnDelete();

            $table->foreignId('product_batch_id')
                ->nullable()
                ->constrained('product_batches')
                ->nullOnDelete();

            $table->decimal('opening_stock', 15, 3)->default(0);
            $table->decimal('quantity', 15, 3)->default(0);
            $table->decimal('reserved_quantity', 15, 3)->default(0);
            $table->decimal('minimum_stock', 15, 3)->default(0);

            $table->decimal('average_cost', 15, 2)->default(0);
            $table->decimal('last_purchase_price', 15, 2)->default(0);

            $table->timestamps();

            $table->unique(
                ['product_id', 'product_variant_id', 'product_batch_id'],
                'inventory_product_variant_batch_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inventories');
    }
};