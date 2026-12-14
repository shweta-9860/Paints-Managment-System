<?php

namespace App\Models;

use App\Traits\BelongsToBranch;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ColourMixingFormula extends Model
{
    use BelongsToBranch;
    protected $fillable = [
        'formula_code',
        'colour_shade_id',
        'base_product_id',
        'base_product_variant_id',
        'pack_size',
        'base_quantity',
        'base_unit',
        'description',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'base_quantity' => 'decimal:3',
            'is_active' => 'boolean',
        ];
    }

    public function colourShade(): BelongsTo
    {
        return $this->belongsTo(ColourShade::class);
    }

    public function baseProduct(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'base_product_id');
    }

    public function baseVariant(): BelongsTo
    {
        return $this->belongsTo(ProductVariant::class, 'base_product_variant_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(ColourMixingFormulaItem::class);
    }
}

