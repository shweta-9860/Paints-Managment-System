
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('expenses', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('shop_id')->index();
            $table->unsignedBigInteger('branch_id')->index();

            $table->foreignId('expense_category_id')
                ->constrained('expense_categories')
                ->restrictOnDelete();

            $table->foreignId('recurring_expense_id')
                ->nullable()
                ->constrained('recurring_expenses')
                ->nullOnDelete();

            $table->string('title', 150);
            $table->decimal('amount', 14, 2);

            // cash, upi, bank_transfer, card, cheque, other
            $table->string('payment_mode', 30);

            $table->string('payment_reference', 100)->nullable();

            $table->date('expense_date');

            $table->string('attachment')->nullable();

            $table->text('notes')->nullable();

            $table->unsignedBigInteger('created_by')->nullable();

            $table->timestamps();

            $table->index(
                ['shop_id', 'branch_id', 'expense_date'],
                'expenses_branch_date_index'
            );

            $table->index(
                ['expense_category_id', 'expense_date'],
                'expenses_category_date_index'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('expenses');
    }
};
