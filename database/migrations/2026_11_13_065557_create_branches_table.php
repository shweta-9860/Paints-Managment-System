<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   
public function up(): void
{
    Schema::create('branches', function (Blueprint $table) {
        $table->id();

        $table->foreignId('shop_id')
              ->constrained('shops')
              ->cascadeOnDelete();

        $table->string('branch_name');
        $table->string('branch_code');

        $table->string('phone', 10)->nullable();

        $table->text('address')->nullable();
        $table->string('city')->nullable();
        $table->string('state')->nullable();
        $table->string('pincode', 6)->nullable();

        $table->boolean('is_main')->default(false);
        $table->boolean('is_active')->default(true);

        $table->timestamps();

        $table->unique(['shop_id', 'branch_code']);
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('branches');
    }
};
