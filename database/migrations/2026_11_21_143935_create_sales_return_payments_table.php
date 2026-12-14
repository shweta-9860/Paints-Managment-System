
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sales_return_payments', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('sales_return_id');

            $table->enum('payment_type', [
                'cash',
                'upi',
                'bank',
                'credit_note',
                'outstanding_adjustment'
            ]);

            $table->decimal('amount', 12, 2)->default(0);

            $table->string('transaction_reference')->nullable();
            $table->text('notes')->nullable();

            $table->dateTime('paid_at')->nullable();

            $table->unsignedBigInteger('created_by')->nullable();

            $table->timestamps();

            $table->index('sales_return_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sales_return_payments');
    }
};
