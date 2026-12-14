<?php

namespace App\Models;

use App\Traits\BelongsToBranch;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ColourMixingFormulaItem extends Model
{
    use BelongsToBranch;
    protected $fillable = [
        'colour_mixing_formula_id',
        'tinter_product_id',
        'tinter_variant_id',
        'quantity',
        'unit',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'decimal:3',
        ];
    }

    public function formula(): BelongsTo
    {
        return $this->belongsTo(ColourMixingFormula::class, 'colour_mixing_formula_id');
    }

    public function tinterProduct(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'tinter_product_id');
    }

    public function tinterVariant(): BelongsTo
    {
        return $this->belongsTo(ProductVariant::class, 'tinter_variant_id');
    }
}

