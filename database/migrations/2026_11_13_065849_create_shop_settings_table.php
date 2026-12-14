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
    Schema::create('shop_settings', function (Blueprint $table) {
        $table->id();

        $table->foreignId('shop_id')
              ->unique()
              ->constrained('shops')
              ->cascadeOnDelete();

        // Tax & GST
        $table->decimal('gst_rate', 5, 2)->default(18.00);
        $table->boolean('gst_enabled')->default(true);

        // Invoice Settings
        $table->string('invoice_prefix', 20)->default('ZPP');
        $table->unsignedBigInteger('invoice_sequence')->default(0);

        // Currency
        $table->string('currency_code', 3)->default('INR');
        $table->string('currency_symbol', 5)->default('₹');

        // Financial Year
        $table->string('financial_year')->nullable();

        // Default Payment
        $table->string('default_payment_method')
              ->default('cash');

        // Invoice Options
        $table->boolean('show_gst_on_invoice')->default(true);
        $table->boolean('show_logo_on_invoice')->default(true);

        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('shop_settings');
    }
};
