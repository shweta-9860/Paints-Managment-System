
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('colour_mixing_formulas', function (Blueprint $table) {
            $table->id();

            $table->string('formula_code', 50)->unique();

            $table->foreignId('colour_shade_id')
                ->constrained('colour_shades')
                ->cascadeOnDelete();

            $table->foreignId('base_product_id')
                ->constrained('products')
                ->restrictOnDelete();

            $table->foreignId('base_product_variant_id')
                ->nullable()
                ->constrained('product_variants')
                ->nullOnDelete();

            $table->string('pack_size', 50);

            $table->decimal('base_quantity', 12, 3);

            $table->string('base_unit', 20)->default('ml');

            $table->text('description')->nullable();

            $table->boolean('is_active')->default(true);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('colour_mixing_formulas');
    }
};
