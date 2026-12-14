
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pos_bills', function (Blueprint $table) {
            $table->id();

            // Branch and invoice details
            $table->unsignedBigInteger('branch_id')->nullable()->index();
            $table->unsignedBigInteger('customer_id')->nullable()->index();

            $table->string('invoice_number');
            $table->string('financial_year', 20);

            // Bill status: held, completed, cancelled
            $table->string('status', 30)->default('held')->index();

            $table->dateTime('bill_date')->nullable();

            // Amounts
            $table->decimal('subtotal', 14, 2)->default(0);
            $table->decimal('line_discount_total', 14, 2)->default(0);

            $table->string('bill_discount_type', 20)->nullable();
            $table->decimal('bill_discount_value', 14, 2)->default(0);
            $table->decimal('bill_discount_amount', 14, 2)->default(0);

            $table->decimal('taxable_amount', 14, 2)->default(0);

            $table->decimal('cgst_amount', 14, 2)->default(0);
            $table->decimal('sgst_amount', 14, 2)->default(0);
            $table->decimal('igst_amount', 14, 2)->default(0);
            $table->decimal('tax_total', 14, 2)->default(0);

            $table->decimal('grand_total', 14, 2)->default(0);
            $table->decimal('paid_amount', 14, 2)->default(0);
            $table->decimal('balance_due', 14, 2)->default(0);

            $table->text('notes')->nullable();

            // User details
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('completed_by')->nullable();

            // Hold / completion / cancellation
            $table->timestamp('held_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamp('cancelled_at')->nullable();
            $table->text('cancellation_reason')->nullable();

            $table->timestamps();

            $table->unique(
                ['branch_id', 'financial_year', 'invoice_number'],
                'pos_bill_branch_fy_invoice_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pos_bills');
    }
};
