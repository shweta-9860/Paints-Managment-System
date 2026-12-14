<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('inventories', function (Blueprint $table) {
            // Preserve the product foreign key support.
            $table->index(
                'product_id',
                'inventories_product_id_branch_index'
            );
        });

        Schema::table('inventories', function (Blueprint $table) {
            // Remove old unique index.
            $table->dropUnique(
                'inventory_product_variant_batch_unique'
            );

            // Create branch-wise unique index.
            $table->unique(
                [
                    'shop_id',
                    'branch_id',
                    'product_id',
                    'product_variant_id',
                    'product_batch_id',
                ],
                'inventory_shop_branch_product_variant_batch_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::table('inventories', function (Blueprint $table) {
            $table->dropUnique(
                'inventory_shop_branch_product_variant_batch_unique'
            );

            $table->unique(
                [
                    'product_id',
                    'product_variant_id',
                    'product_batch_id',
                ],
                'inventory_product_variant_batch_unique'
            );

            $table->dropIndex(
                'inventories_product_id_branch_index'
            );
        });
    }
};
