
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tinting_job_items', function (Blueprint $table) {
            $table->id();

            $table->foreignId('tinting_job_id')
                ->constrained('tinting_jobs')
                ->cascadeOnDelete();

            $table->foreignId('product_id')
                ->constrained('products')
                ->restrictOnDelete();

            $table->foreignId('product_variant_id')
                ->nullable()
                ->constrained('product_variants')
                ->nullOnDelete();

            $table->string('item_type', 30); // base or tinter

            $table->decimal('quantity', 12, 3);

            $table->string('unit', 20)->default('ml');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tinting_job_items');
    }
};
