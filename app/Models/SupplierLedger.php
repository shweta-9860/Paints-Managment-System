<?php

namespace App\Models;

use App\Traits\BelongsToBranch;

use Illuminate\Database\Eloquent\Model;

class SupplierLedger extends Model
{
    use BelongsToBranch;
    protected $fillable = [
        'supplier_id',
        'transaction_date',
        'transaction_type',
        'reference_no',
        'description',
        'debit',
        'credit',
        'balance',
    ];

    protected function casts(): array
    {
        return [
            'transaction_date' => 'date',
            'debit' => 'decimal:2',
            'credit' => 'decimal:2',
            'balance' => 'decimal:2',
        ];
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }
}

