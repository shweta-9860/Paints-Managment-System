
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('colour_shades', function (Blueprint $table) {
            $table->id();

            $table->string('shade_code', 50)->unique();
            $table->string('shade_name', 150);

            $table->foreignId('brand_id')
                ->constrained('brands')
                ->cascadeOnDelete();

            $table->foreignId('paint_finish_id')
                ->constrained('paint_finishes')
                ->cascadeOnDelete();

            $table->string('base_paint', 150)->nullable();
            $table->json('compatible_tinters')->nullable();

            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('colour_shades');
    }
};
