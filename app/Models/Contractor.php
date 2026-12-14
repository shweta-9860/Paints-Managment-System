<?php

namespace App\Models;

use App\Traits\BelongsToBranch;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Contractor extends Model
{
    use BelongsToBranch, SoftDeletes;

    protected $fillable = [
        'contractor_code',
        'name',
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
        'commission_type',
        'commission_rate',
        'is_active',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'commission_rate' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    public function commissions(): HasMany
    {
        return $this->hasMany(ContractorCommission::class);
    }

    public function payouts(): HasMany
    {
        return $this->hasMany(ContractorPayout::class);
    }
}
