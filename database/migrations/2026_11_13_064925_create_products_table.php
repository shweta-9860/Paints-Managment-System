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
    Schema::create('products', function (Blueprint $table) {
        $table->id();
        $table->string('product_name');
        $table->string('sku')->unique();
        $table->string('brand')->nullable();
        $table->string('category')->nullable();
        $table->string('unit')->default('Piece');
        $table->decimal('purchase_price', 12, 2)->default(0);
        $table->decimal('selling_price', 12, 2)->default(0);
        $table->decimal('stock_quantity', 12, 2)->default(0);
        $table->decimal('min_stock', 12, 2)->default(0);
        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
