<?php

namespace App\Models;

use App\Traits\BelongsToBranch;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TintingJob extends Model
{
    use BelongsToBranch;
    protected $fillable = [
        'job_number',
        'customer_id',
        'colour_shade_id',
        'colour_mixing_formula_id',
        'pack_size',
        'pack_quantity',
        'total_base_quantity',
        'base_unit',
        'total_tinter_quantity',
        'status',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'pack_quantity' => 'integer',
            'total_base_quantity' => 'decimal:3',
            'total_tinter_quantity' => 'decimal:3',
        ];
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function colourShade(): BelongsTo
    {
        return $this->belongsTo(ColourShade::class);
    }

    public function formula(): BelongsTo
    {
        return $this->belongsTo(
            ColourMixingFormula::class,
            'colour_mixing_formula_id'
        );
    }

    public function items(): HasMany
    {
        return $this->hasMany(TintingJobItem::class);
    }
}

