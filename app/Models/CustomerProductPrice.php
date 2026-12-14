<?php

namespace App\Models;

use App\Traits\BelongsToBranch;

use Illuminate\Database\Eloquent\Model;

class CustomerProductPrice extends Model
{
    use BelongsToBranch;
    protected $fillable = [
        'customer_id',
        'product_id',
        'custom_price',
        'discount_percentage',
        'valid_from',
        'valid_until',
        'status',
    ];

    protected $casts = [
        'custom_price' => 'decimal:2',
        'discount_percentage' => 'decimal:2',
        'valid_from' => 'date',
        'valid_until' => 'date',
        'status' => 'boolean',
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}

