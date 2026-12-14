<?php

namespace App\Models;

use App\Traits\BelongsToBranch;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    use BelongsToBranch;
    protected $fillable = [
        'customer_code',
        'name',
        'customer_type',
        'phone',
        'alternate_phone',
        'email',
        'gstin',
        'address',
        'city',
        'state',
        'pincode',
        'credit_limit',
        'opening_balance',
        'status',
        'notes',
        'discount_percentage',
    ];

    protected $casts = [
        'credit_limit' => 'decimal:2',
        'opening_balance' => 'decimal:2',
        'status' => 'boolean',
    ];
    public function ledgerEntries()
{
    return $this->hasMany(CustomerLedgerEntry::class);
}
public function payments()
{
    return $this->hasMany(CustomerPayment::class);
}
public function getOutstandingAttribute(): float
{
    $debit = (float) $this->ledgerEntries()->sum('debit');
    $credit = (float) $this->ledgerEntries()->sum('credit');

    return (float) $this->opening_balance + $debit - $credit;
}

public function getAvailableCreditAttribute(): float
{
    return max(0, (float) $this->credit_limit - $this->outstanding);
}

public function getCreditLimitExceededAttribute(): bool
{
    return $this->outstanding > (float) $this->credit_limit;
}
public function productPrices()
{
    return $this->hasMany(CustomerProductPrice::class);
}
}

