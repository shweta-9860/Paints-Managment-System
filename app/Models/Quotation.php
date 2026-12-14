<?php

namespace App\Models;

use App\Traits\BelongsToBranch;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Quotation extends Model
{
    use BelongsToBranch;

    protected $fillable = [
        'shop_id',
        'branch_id',
        'quotation_number',
        'customer_id',
        'quotation_date',
        'valid_until',
        'subtotal',
        'discount_type_value',
        'discount_amount',
        'cgst_amount',
        'sgst_amount',
        'igst_amount',
        'taxable_amount',
        'grand_total',
        'status',
        'terms_conditions',
        'notes',
        'pos_bill_id',
        'converted_at',
        'created_by',
    ];

    protected $casts = [
        'quotation_date' => 'date',
        'valid_until' => 'date',
        'converted_at' => 'datetime',
        'subtotal' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'grand_total' => 'decimal:2',
    ];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(QuotationItem::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
