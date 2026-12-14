
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sales_return_items', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('sales_return_id');
            $table->unsignedBigInteger('pos_bill_item_id');

            $table->unsignedBigInteger('product_id');
            $table->unsignedBigInteger('product_variant_id')->nullable();

            $table->string('product_name');
            $table->string('variant_name')->nullable();

            $table->decimal('sold_quantity', 12, 2)->default(0);
            $table->decimal('return_quantity', 12, 2)->default(0);

            $table->decimal('unit_price', 12, 2)->default(0);
            $table->decimal('gst_rate', 5, 2)->default(0);

            $table->decimal('cgst_amount', 12, 2)->default(0);
            $table->decimal('sgst_amount', 12, 2)->default(0);
            $table->decimal('igst_amount', 12, 2)->default(0);

            $table->decimal('total_amount', 12, 2)->default(0);

            $table->enum('stock_status', [
                'restock',
                'damaged'
            ])->default('restock');

            $table->text('reason')->nullable();

            $table->timestamps();

            $table->index('sales_return_id');
            $table->index('product_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sales_return_items');
    }
};
