<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Traits\BelongsToBranch;
class Product extends Model
{
    use BelongsToBranch;
    
    protected $fillable = [
        'product_name',
        'sku',
        'barcode',
        'brand',
        'category',
        'hsn_code',
        'gst_rate',
        'mrp',
        'unit',
        'purchase_price',
        'selling_price',
        'stock_quantity',
        'min_stock',
    ];

    protected $casts = [
        'purchase_price' => 'decimal:2',
        'selling_price' => 'decimal:2',
        'mrp' => 'decimal:2',
        'gst_rate' => 'decimal:2',
        'stock_quantity' => 'decimal:2',
        'min_stock' => 'decimal:2',
    ];

    // Product Variants
    public function variants(): HasMany
    {
        return $this->hasMany(ProductVariant::class);
    }

    // Product Batches
    public function batches(): HasMany
    {
        return $this->hasMany(ProductBatch::class);
    }

    // Base Colour Mixing Formulas
    public function baseMixingFormulas(): HasMany
    {
        return $this->hasMany(ColourMixingFormula::class, 'base_product_id');
    }

    // Tinter Formula Items
    public function tinterFormulaItems(): HasMany
    {
        return $this->hasMany(ColourMixingFormulaItem::class, 'tinter_product_id');
    }
}
