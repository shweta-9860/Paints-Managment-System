
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('shop_settings', function (Blueprint $table) {

            // Keep the foreign key supported by a normal index.
            $table->index('shop_id', 'shop_settings_shop_id_index');

            // Remove the old shop-wise unique constraint.
            $table->dropUnique('shop_settings_shop_id_unique');

            // Allow one settings record per branch.
            $table->unique(
                ['shop_id', 'branch_id'],
                'shop_settings_shop_branch_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::table('shop_settings', function (Blueprint $table) {
            $table->dropUnique('shop_settings_shop_branch_unique');
        });
    }
};
