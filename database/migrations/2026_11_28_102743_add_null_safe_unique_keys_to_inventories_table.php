<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("
            ALTER TABLE inventories
            ADD COLUMN inventory_shop_key BIGINT UNSIGNED
                AS (IFNULL(shop_id, 0)) PERSISTENT,
            ADD COLUMN inventory_branch_key BIGINT UNSIGNED
                AS (IFNULL(branch_id, 0)) PERSISTENT,
            ADD COLUMN inventory_variant_key BIGINT UNSIGNED
                AS (IFNULL(product_variant_id, 0)) PERSISTENT,
            ADD COLUMN inventory_batch_key BIGINT UNSIGNED
                AS (IFNULL(product_batch_id, 0)) PERSISTENT
        ");

        DB::statement("
            ALTER TABLE inventories
            DROP INDEX inventory_shop_branch_product_variant_batch_unique
        ");

        DB::statement("
            ALTER TABLE inventories
            ADD UNIQUE INDEX inventory_null_safe_unique (
                inventory_shop_key,
                inventory_branch_key,
                product_id,
                inventory_variant_key,
                inventory_batch_key
            )
        ");
    }

    public function down(): void
    {
        DB::statement("
            ALTER TABLE inventories
            DROP INDEX inventory_null_safe_unique
        ");

        DB::statement("
            ALTER TABLE inventories
            ADD UNIQUE INDEX inventory_shop_branch_product_variant_batch_unique (
                shop_id,
                branch_id,
                product_id,
                product_variant_id,
                product_batch_id
            )
        ");

        DB::statement("
            ALTER TABLE inventories
            DROP COLUMN inventory_shop_key,
            DROP COLUMN inventory_branch_key,
            DROP COLUMN inventory_variant_key,
            DROP COLUMN inventory_batch_key
        ");
    }
};
