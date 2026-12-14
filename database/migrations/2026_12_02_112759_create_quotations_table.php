<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('quotations', function (Blueprint $table) {
            $table->id();

            // Shop and Branch Isolation
            $table->foreignId('shop_id')->nullable()->index();
            $table->foreignId('branch_id')->nullable()->index();

            // Quotation Details
            $table->string('quotation_number')->unique();
            $table->foreignId('customer_id')->nullable()->constrained('customers')->nullOnDelete();

            $table->date('quotation_date');
            $table->date('valid_until');

            // Amount Details
            $table->decimal('subtotal', 15, 2)->default(0);
            $table->decimal('discount_type_value', 15, 2)->default(0);
            $table->decimal('discount_amount', 15, 2)->default(0);

            $table->decimal('cgst_amount', 15, 2)->default(0);
            $table->decimal('sgst_amount', 15, 2)->default(0);
            $table->decimal('igst_amount', 15, 2)->default(0);

            $table->decimal('taxable_amount', 15, 2)->default(0);
            $table->decimal('grand_total', 15, 2)->default(0);

            // Status
            $table->enum('status', [
                'draft',
                'sent',
                'accepted',
                'expired'
            ])->default('draft');

            $table->text('terms_conditions')->nullable();
            $table->text('notes')->nullable();

            // Invoice Conversion
            $table->unsignedBigInteger('pos_bill_id')->nullable()->index();
            $table->timestamp('converted_at')->nullable();

            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();

            $table->timestamps();

            $table->index(['shop_id', 'branch_id', 'status']);
            $table->index(['quotation_date', 'valid_until']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('quotations');
    }
};
