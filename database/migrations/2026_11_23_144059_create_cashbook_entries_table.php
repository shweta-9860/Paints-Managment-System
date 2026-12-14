
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cashbook_entries', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('shop_id')->index();
            $table->unsignedBigInteger('branch_id')->index();

            $table->unsignedBigInteger('financial_account_id')->nullable();

            $table->date('entry_date');

            $table->enum('entry_type', [
                'credit',
                'debit'
            ]);

            $table->enum('transaction_type', [
                'opening_balance',
                'sales',
                'expense',
                'purchase',
                'customer_payment',
                'supplier_payment',
                'deposit',
                'withdrawal',
                'transfer',
                'adjustment',
                'other'
            ]);

            $table->decimal('amount', 14, 2);

            $table->string('payment_method', 30)->nullable();
            $table->string('reference_number', 100)->nullable();

            $table->text('description')->nullable();

            // Original transaction reference, if applicable
            $table->string('source_type', 100)->nullable();
            $table->unsignedBigInteger('source_id')->nullable();

            $table->unsignedBigInteger('created_by')->nullable();

            $table->timestamps();

            $table->foreign('financial_account_id')
                ->references('id')
                ->on('financial_accounts')
                ->nullOnDelete();

            $table->index(
                ['shop_id', 'branch_id', 'entry_date'],
                'cashbook_shop_branch_date_idx'
            );

            $table->index(
                ['source_type', 'source_id'],
                'cashbook_source_idx'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cashbook_entries');
    }
};
