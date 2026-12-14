
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('colour_mixing_formula_items', function (Blueprint $table) {
            $table->id();

            $table->foreignId('colour_mixing_formula_id')
                ->constrained('colour_mixing_formulas')
                ->cascadeOnDelete();

            $table->foreignId('tinter_product_id')
                ->constrained('products')
                ->restrictOnDelete();

            $table->foreignId('tinter_variant_id')
                ->nullable()
                ->constrained('product_variants')
                ->nullOnDelete();

            $table->decimal('quantity', 12, 3);

            $table->string('unit', 20)->default('ml');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('colour_mixing_formula_items');
    }
};
