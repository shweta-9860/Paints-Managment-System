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
    Schema::create('shops', function (Blueprint $table) {
        $table->id();

        $table->string('shop_name');
        $table->string('legal_name')->nullable();

        $table->string('gstin', 15)->nullable()->unique();

        $table->string('phone', 10)->nullable();
        $table->string('email')->nullable();

        $table->text('address')->nullable();
        $table->string('city')->nullable();
        $table->string('state')->nullable();
        $table->string('pincode', 6)->nullable();

        $table->string('logo')->nullable();

        $table->boolean('is_active')->default(true);

        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('shops');
    }
};
