
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    if (!Schema::hasColumn('product_variants', 'barcode')) {
        return;
    }

    $indexes = collect(DB::select("SHOW INDEX FROM product_variants"))
        ->pluck('Key_name')
        ->unique();

    if (!$indexes->contains('product_variants_barcode_unique')) {
        Schema::table('product_variants', function (Blueprint $table) {
            $table->unique('barcode', 'product_variants_barcode_unique');
        });
    }
}
    public function down(): void
{
    // Keep the existing unique index.
}
};
