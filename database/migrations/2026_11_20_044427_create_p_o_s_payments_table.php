
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pos_payments', function (Blueprint $table) {
            $table->id();

            $table->foreignId('pos_bill_id')
                ->constrained('pos_bills')
                ->cascadeOnDelete();

            // cash, upi, card, bank_transfer, credit
            $table->string('payment_method', 30);

            $table->decimal('amount', 14, 2)->default(0);

            $table->string('transaction_reference')->nullable();
            $table->text('notes')->nullable();

            $table->timestamp('paid_at')->nullable();

            $table->unsignedBigInteger('received_by')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pos_payments');
    }
};
