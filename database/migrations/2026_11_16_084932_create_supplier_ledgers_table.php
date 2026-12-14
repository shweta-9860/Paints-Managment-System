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
    Schema::create('supplier_ledgers', function (Blueprint $table) {
        $table->id();

        $table->foreignId('supplier_id')
            ->constrained('suppliers')
            ->cascadeOnDelete();

        $table->date('transaction_date');

        $table->string('transaction_type', 30);
        // opening, purchase, payment, adjustment

        $table->string('reference_no')->nullable();
        $table->string('description')->nullable();

        $table->decimal('debit', 15, 2)->default(0);
        $table->decimal('credit', 15, 2)->default(0);

        $table->decimal('balance', 15, 2)->default(0);

        $table->timestamps();

        $table->index(['supplier_id', 'transaction_date']);
    });
}

public function down(): void
{
    Schema::dropIfExists('supplier_ledgers');
}


    /**
     * Reverse the migrations.
     */
   
};
