<?php

namespace App\Models;

use App\Traits\BelongsToBranch;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SalesReturn extends Model
{
    use BelongsToBranch;

    protected $fillable = [
        'shop_id',
        'branch_id',
        'pos_bill_id',
        'customer_id',
        'return_number',
        'return_date',
        'return_type',
        'return_reason',
        'subtotal',
        'cgst_amount',
        'sgst_amount',
        'igst_amount',
        'total_amount',
        'refund_amount',
        'adjusted_amount',
        'status',
        'created_by',
    ];

    protected $casts = [
        'return_date' => 'date',
        'subtotal' => 'decimal:2',
        'cgst_amount' => 'decimal:2',
        'sgst_amount' => 'decimal:2',
        'igst_amount' => 'decimal:2',
        'total_amount' => 'decimal:2',
        'refund_amount' => 'decimal:2',
        'adjusted_amount' => 'decimal:2',
    ];

    public function items(): HasMany
    {
        return $this->hasMany(SalesReturnItem::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(SalesReturnPayment::class);
    }

    public function bill(): BelongsTo
    {
        return $this->belongsTo(POSBill::class, 'pos_bill_id');
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
