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
        
Schema::create('purchase_invoice_items', function (Blueprint $table) {
    $table->id();

    $table->foreignId('purchase_invoice_id')
        ->constrained('purchase_invoices')
        ->cascadeOnDelete();

    $table->foreignId('product_id')
        ->nullable()
        ->constrained('products')
        ->nullOnDelete();

    $table->string('product_name');
    $table->decimal('quantity', 15, 3);
    $table->string('unit')->default('pcs');
    $table->decimal('unit_price', 15, 2);
    $table->decimal('tax_percent', 5, 2)->default(0);
    $table->decimal('line_total', 15, 2);

    $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('purchase_invoice_items');
    }
};
