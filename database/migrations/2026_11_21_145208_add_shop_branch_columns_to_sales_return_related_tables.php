
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Add branch isolation columns to sales_return_items
        Schema::table('sales_return_items', function (Blueprint $table) {
            $table->unsignedBigInteger('shop_id')->after('id');
            $table->unsignedBigInteger('branch_id')->after('shop_id');
        });

        // Add branch isolation columns to sales_return_payments
        Schema::table('sales_return_payments', function (Blueprint $table) {
            $table->unsignedBigInteger('shop_id')->after('id');
            $table->unsignedBigInteger('branch_id')->after('shop_id');
        });

        // Update quantity precision to support 3 decimal places
        Schema::table('sales_return_items', function (Blueprint $table) {
            $table->decimal('sold_quantity', 12, 3)->default(0)->change();
            $table->decimal('return_quantity', 12, 3)->default(0)->change();
        });
    }

    public function down(): void
    {
        Schema::table('sales_return_items', function (Blueprint $table) {
            $table->decimal('sold_quantity', 12, 2)->default(0)->change();
            $table->decimal('return_quantity', 12, 2)->default(0)->change();

            $table->dropColumn(['shop_id', 'branch_id']);
        });

        Schema::table('sales_return_payments', function (Blueprint $table) {
            $table->dropColumn(['shop_id', 'branch_id']);
        });
    }
};
