
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('recurring_expenses', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('shop_id')->index();
            $table->unsignedBigInteger('branch_id')->index();

            $table->foreignId('expense_category_id')
                ->constrained('expense_categories')
                ->restrictOnDelete();

            $table->string('title', 150);
            $table->decimal('amount', 14, 2);

            $table->string('payment_mode', 30)->default('cash');

            // daily, weekly, monthly, yearly
            $table->string('frequency', 20);

            $table->date('start_date');
            $table->date('end_date')->nullable();
            $table->date('next_due_date');

            $table->timestamp('last_generated_at')->nullable();

            $table->text('notes')->nullable();

            $table->boolean('is_active')->default(true);

            $table->unsignedBigInteger('created_by')->nullable();

            $table->timestamps();

            $table->index(
                ['shop_id', 'branch_id', 'next_due_date'],
                'recurring_expenses_branch_due_index'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('recurring_expenses');
    }
};
