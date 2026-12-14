<?php

namespace App\Models;

use App\Traits\BelongsToBranch;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ColourShade extends Model
{
    use BelongsToBranch;
    protected $fillable = [
        'shade_code',
        'shade_name',
        'hex_color',
        'brand_id',
        'paint_finish_id',
        'base_paint',
        'compatible_tinters',
        'description',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'compatible_tinters' => 'array',
            'is_active' => 'boolean',
        ];
    }

    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class);
    }

    public function paintFinish(): BelongsTo
    {
        return $this->belongsTo(PaintFinish::class);
    }

    public function mixingFormulas(): HasMany
    {
        return $this->hasMany(ColourMixingFormula::class);
    }
}

