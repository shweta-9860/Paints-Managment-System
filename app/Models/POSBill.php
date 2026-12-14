<?php

namespace App\Models;

use App\Traits\BelongsToBranch;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class POSBill extends Model
{
    use BelongsToBranch;

    protected $table = 'pos_bills';

    protected $fillable = [
        'branch_id',
        'contractor_id',
        'customer_id',
        'invoice_number',
        'financial_year',
        'status',
        'billing_type',
        'bill_date',
        'subtotal',
        'line_discount_total',
        'bill_discount_type',
        'bill_discount_value',
        'bill_discount_amount',
        'taxable_amount',
        'cgst_amount',
        'sgst_amount',
        'igst_amount',
        'tax_total',
        'grand_total',
        'paid_amount',
        'balance_due',
        'notes',
        'created_by',
        'completed_by',
        'held_at',
        'completed_at',
        'cancelled_at',
        'cancellation_reason',
    ];

    protected $casts = [
        'bill_date' => 'datetime',
        'held_at' => 'datetime',
        'completed_at' => 'datetime',
        'cancelled_at' => 'datetime',

        'subtotal' => 'decimal:2',
        'line_discount_total' => 'decimal:2',
        'bill_discount_value' => 'decimal:2',
        'bill_discount_amount' => 'decimal:2',
        'taxable_amount' => 'decimal:2',
        'cgst_amount' => 'decimal:2',
        'sgst_amount' => 'decimal:2',
        'igst_amount' => 'decimal:2',
        'tax_total' => 'decimal:2',
        'grand_total' => 'decimal:2',
        'paid_amount' => 'decimal:2',
        'balance_due' => 'decimal:2',
    ];

    public function items(): HasMany
    {
        return $this->hasMany(POSBillItem::class, 'pos_bill_id');
    }

    public function payments(): HasMany
    {
        return $this->hasMany(POSPayment::class, 'pos_bill_id');
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class, 'branch_id');
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function completedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'completed_by');
    }
    public function contractor(): BelongsTo
{
    return $this->belongsTo(Contractor::class, 'contractor_id');
}
}
