
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tinting_jobs', function (Blueprint $table) {
            $table->id();

            $table->string('job_number', 50)->unique();

            $table->foreignId('customer_id')
                ->nullable()
                ->constrained('customers')
                ->nullOnDelete();

            $table->foreignId('colour_shade_id')
                ->constrained('colour_shades')
                ->restrictOnDelete();

            $table->foreignId('colour_mixing_formula_id')
                ->constrained('colour_mixing_formulas')
                ->restrictOnDelete();

            $table->string('pack_size', 50);
            $table->unsignedInteger('pack_quantity')->default(1);

            $table->decimal('total_base_quantity', 12, 3)->default(0);
            $table->string('base_unit', 20)->default('ml');

            $table->decimal('total_tinter_quantity', 12, 3)->default(0);

            $table->string('status', 30)->default('pending');

            $table->text('notes')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tinting_jobs');
    }
};
