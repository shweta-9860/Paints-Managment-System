
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_batches', function (Blueprint $table) {
            $table->id();

            $table->foreignId('product_id')
                ->constrained('products')
                ->cascadeOnDelete();

            $table->foreignId('variant_id')
                ->nullable()
                ->constrained('product_variants')
                ->nullOnDelete();

            $table->string('batch_number')->unique();

            $table->date('manufacture_date')->nullable();
            $table->date('expiry_date')->nullable();

            $table->decimal('purchase_quantity', 12, 3)->default(0);
            $table->decimal('available_quantity', 12, 3)->default(0);

            $table->decimal('purchase_price', 12, 2)->default(0);

            $table->unsignedBigInteger('supplier_id')->nullable();

            $table->boolean('status')->default(true);

            $table->timestamps();

            $table->index('expiry_date');
            $table->index('product_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_batches');
    }
};
