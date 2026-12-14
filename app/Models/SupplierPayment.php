<?php

namespace App\Models;

use App\Traits\BelongsToBranch;

use Illuminate\Database\Eloquent\Model;

class SupplierPayment extends Model
{
    use BelongsToBranch;
    protected $fillable = [
        'supplier_id',
        'payment_date',
        'payment_number',
        'payment_mode',
        'reference_no',
        'amount',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'payment_date' => 'date',
            'amount' => 'decimal:2',
        ];
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }
    public function allocations()
{
    return $this->hasMany(
        SupplierPaymentAllocation::class,
        'supplier_payment_id'
    );
}
}

