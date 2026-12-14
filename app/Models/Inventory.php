<?php

namespace App\Models;

use App\Traits\BelongsToBranch;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Inventory extends Model
{
    use BelongsToBranch;
    protected $fillable = [
        'product_id',
        'product_variant_id',
        'product_batch_id',
        'opening_stock',
        'quantity',
        'reserved_quantity',
        'minimum_stock',
        'average_cost',
        'last_purchase_price',
    ];

    protected $casts = [
        'opening_stock' => 'decimal:3',
        'quantity' => 'decimal:3',
        'reserved_quantity' => 'decimal:3',
        'minimum_stock' => 'decimal:3',
        'average_cost' => 'decimal:2',
        'last_purchase_price' => 'decimal:2',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function variant(): BelongsTo
    {
        return $this->belongsTo(ProductVariant::class, 'product_variant_id');
    }

    public function batch(): BelongsTo
    {
        return $this->belongsTo(ProductBatch::class, 'product_batch_id');
    }

    public function ledgers(): HasMany
    {
        return $this->hasMany(StockLedger::class);
    }

    public function adjustments(): HasMany
    {
        return $this->hasMany(StockAdjustment::class);
    }

    public function countItems(): HasMany
    {
        return $this->hasMany(StockCountItem::class);
    }

    public function getAvailableQuantityAttribute(): float
    {
        return (float) $this->quantity - (float) $this->reserved_quantity;
    }

    public function getIsLowStockAttribute(): bool
    {
        return $this->quantity <= $this->minimum_stock;
    }
}

