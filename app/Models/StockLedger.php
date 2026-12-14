<?php

namespace App\Models;

use App\Traits\BelongsToBranch;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StockLedger extends Model
{
    use BelongsToBranch;
    protected $fillable = [
        'inventory_id',
        'transaction_type',
        'reference_type',
        'reference_id',
        'reference_number',
        'quantity_in',
        'quantity_out',
        'before_quantity',
        'after_quantity',
        'unit_cost',
        'total_cost',
        'notes',
        'created_by',
    ];

    protected $casts = [
        'quantity_in' => 'decimal:3',
        'quantity_out' => 'decimal:3',
        'before_quantity' => 'decimal:3',
        'after_quantity' => 'decimal:3',
        'unit_cost' => 'decimal:2',
        'total_cost' => 'decimal:2',
    ];

    public function inventory(): BelongsTo
    {
        return $this->belongsTo(Inventory::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}

