
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pos_bill_items', function (Blueprint $table) {
            $table->id();

            $table->foreignId('pos_bill_id')
                ->constrained('pos_bills')
                ->cascadeOnDelete();

            $table->unsignedBigInteger('product_id')->nullable()->index();
            $table->unsignedBigInteger('product_variant_id')->nullable()->index();

            // Product snapshot at billing time
            $table->string('product_name');
            $table->string('variant_name')->nullable();
            $table->string('sku')->nullable();
            $table->string('barcode')->nullable();
            $table->string('hsn_code')->nullable();
            $table->string('unit')->nullable();

            // Quantity and price
            $table->decimal('quantity', 12, 3)->default(1);
            $table->decimal('mrp', 14, 2)->default(0);
            $table->decimal('unit_price', 14, 2)->default(0);
            $table->decimal('gross_amount', 14, 2)->default(0);

            // Discount
            $table->string('discount_type', 20)->nullable();
            $table->decimal('discount_value', 14, 2)->default(0);
            $table->decimal('discount_amount', 14, 2)->default(0);

            // GST
            $table->decimal('taxable_amount', 14, 2)->default(0);
            $table->decimal('gst_rate', 7, 2)->default(0);

            $table->decimal('cgst_amount', 14, 2)->default(0);
            $table->decimal('sgst_amount', 14, 2)->default(0);
            $table->decimal('igst_amount', 14, 2)->default(0);

            $table->decimal('total_amount', 14, 2)->default(0);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pos_bill_items');
    }
};
