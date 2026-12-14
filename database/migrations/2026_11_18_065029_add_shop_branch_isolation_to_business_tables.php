
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Business tables requiring branch-wise isolation.
     */
    private array $tables = [
        'products',
        'brands',
        'categories',
        'customers',
        'sales',
        'product_variants',
        'product_batches',
        'customer_ledger_entries',
        'customer_payments',
        'customer_product_prices',
        'inventories',
        'stock_ledgers',
        'stock_adjustments',
        'stock_counts',
        'stock_count_items',
        'suppliers',
        'supplier_ledgers',
        'supplier_payments',
        'purchase_invoices',
        'purchase_invoice_items',
        'supplier_payment_allocations',
        'paint_finishes',
        'colour_shades',
        'colour_mixing_formulas',
        'colour_mixing_formula_items',
        'tinting_jobs',
        'tinting_job_items',
        'shop_settings',
        'notifications',
    ];

    public function up(): void
    {
        foreach ($this->tables as $tableName) {

            if (!Schema::hasTable($tableName)) {
                continue;
            }

            Schema::table($tableName, function (Blueprint $table) use ($tableName) {

                if (!Schema::hasColumn($tableName, 'shop_id')) {
                    $table->unsignedBigInteger('shop_id')->nullable();
                }

                if (!Schema::hasColumn($tableName, 'branch_id')) {
                    $table->unsignedBigInteger('branch_id')->nullable();
                }

            });
        }
    }

  
public function down(): void
{
    foreach ($this->tables as $tableName) {

        if (!Schema::hasTable($tableName)) {
            continue;
        }

        Schema::table($tableName, function (Blueprint $table) use ($tableName) {

            $columns = [];

            // shop_settings already had shop_id before this migration.
            if (
                $tableName !== 'shop_settings' &&
                Schema::hasColumn($tableName, 'shop_id')
            ) {
                $columns[] = 'shop_id';
            }

            if (Schema::hasColumn($tableName, 'branch_id')) {
                $columns[] = 'branch_id';
            }

            if (!empty($columns)) {
                $table->dropColumn($columns);
            }
        });
    }
}
};

    
