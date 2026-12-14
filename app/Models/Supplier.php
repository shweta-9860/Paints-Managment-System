<?php

namespace App\Models;

use App\Traits\BelongsToBranch;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Supplier extends Model
{
    use BelongsToBranch;
    use SoftDeletes;

    protected $fillable = [
        'supplier_code',
        'supplier_name',
        'contact_person',
        'phone',
        'alternate_phone',
        'email',
        'gstin',
        'pan',
        'address',
        'city',
        'state',
        'pincode',
        'payment_terms_days',
        'opening_balance',
        'opening_balance_type',
        'notes',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'opening_balance' => 'decimal:2',
            'payment_terms_days' => 'integer',
            'is_active' => 'boolean',
        ];
    }
    public function ledgerEntries()
{
    return $this->hasMany(SupplierLedger::class);
}

public function payments()
{
    return $this->hasMany(SupplierPayment::class);
}

}

