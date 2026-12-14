<?php

namespace App\Models;

use App\Traits\BelongsToBranch;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductBatch extends Model
{
    use BelongsToBranch;
    protected $fillable = [
        'product_id',
        'variant_id',
        'batch_number',
        'manufacture_date',
        'expiry_date',
        'purchase_quantity',
        'available_quantity',
        'purchase_price',
        'supplier_id',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'manufacture_date' => 'date',
            'expiry_date' => 'date',
            'purchase_quantity' => 'decimal:3',
            'available_quantity' => 'decimal:3',
            'purchase_price' => 'decimal:2',
            'status' => 'boolean',
        ];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function variant(): BelongsTo
    {
        return $this->belongsTo(ProductVariant::class);
    }
}

