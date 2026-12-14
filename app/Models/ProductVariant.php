<?php

namespace App\Models;

use App\Traits\BelongsToBranch;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProductVariant extends Model
{
    use BelongsToBranch;
    protected $fillable = [
        'product_id',
        'variant_name',
        'size',
        'base',
        'finish',
        'shade',
        'sku',
        'barcode',
        'purchase_price',
        'selling_price',
        'mrp',
        'stock_quantity',
        'min_stock',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'purchase_price' => 'decimal:2',
            'selling_price' => 'decimal:2',
            'mrp' => 'decimal:2',
            'stock_quantity' => 'integer',
            'min_stock' => 'integer',
            'status' => 'boolean',
        ];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function baseMixingFormulas(): HasMany
    {
        return $this->hasMany(
            ColourMixingFormula::class,
            'base_product_variant_id'
        );
    }

    public function tinterFormulaItems(): HasMany
    {
        return $this->hasMany(
            ColourMixingFormulaItem::class,
            'tinter_variant_id'
        );
    }
}

