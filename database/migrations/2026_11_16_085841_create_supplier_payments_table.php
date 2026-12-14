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
    Schema::create('supplier_payments', function (Blueprint $table) {
        $table->id();

        $table->foreignId('supplier_id')
              ->constrained('suppliers')
              ->cascadeOnDelete();

        $table->date('payment_date');
        $table->string('payment_number')->unique();
        $table->string('payment_mode', 30);
        $table->string('reference_no')->nullable();
        $table->decimal('amount', 15, 2);
        $table->text('notes')->nullable();

        $table->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('supplier_payments');
}
};
