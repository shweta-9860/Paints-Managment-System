
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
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

            if (
                !Schema::hasColumn($tableName, 'shop_id') ||
                !Schema::hasColumn($tableName, 'branch_id')
            ) {
                continue;
            }

            DB::table($tableName)
                ->whereNull('shop_id')
                ->update(['shop_id' => 1]);

            DB::table($tableName)
                ->whereNull('branch_id')
                ->update(['branch_id' => 1]);
        }
    }

    public function down(): void
    {
        // Intentionally preserve assigned ownership data.
    }
};
