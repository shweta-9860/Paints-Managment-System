<?php

namespace App\Models;

use App\Traits\BelongsToBranch;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class FinancialAccount extends Model
{
    use BelongsToBranch;

    protected $fillable = [
        'shop_id',
        'branch_id',
        'account_name',
        'account_type',
        'account_number',
        'bank_name',
        'upi_id',
        'opening_balance',
        'current_balance',
        'is_active',
        'notes',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'opening_balance' => 'decimal:2',
            'current_balance' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    public function cashbookEntries(): HasMany
    {
        return $this->hasMany(CashbookEntry::class, 'financial_account_id');
    }
}
