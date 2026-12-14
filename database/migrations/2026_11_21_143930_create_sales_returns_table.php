
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sales_returns', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('shop_id');
            $table->unsignedBigInteger('branch_id');

            $table->unsignedBigInteger('pos_bill_id');
            $table->unsignedBigInteger('customer_id')->nullable();

            $table->string('return_number')->unique();
            $table->date('return_date');

            $table->enum('return_type', ['full', 'partial']);
            $table->text('return_reason')->nullable();

            $table->decimal('subtotal', 12, 2)->default(0);
            $table->decimal('cgst_amount', 12, 2)->default(0);
            $table->decimal('sgst_amount', 12, 2)->default(0);
            $table->decimal('igst_amount', 12, 2)->default(0);
            $table->decimal('total_amount', 12, 2)->default(0);

            $table->decimal('refund_amount', 12, 2)->default(0);
            $table->decimal('adjusted_amount', 12, 2)->default(0);

            $table->enum('status', [
                'completed',
                'pending',
                'cancelled'
            ])->default('completed');

            $table->unsignedBigInteger('created_by')->nullable();

            $table->timestamps();

            $table->index(['shop_id', 'branch_id']);
            $table->index('pos_bill_id');
            $table->index('customer_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sales_returns');
    }
};
