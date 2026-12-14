<?php

namespace App\Models;

use App\Traits\BelongsToBranch;

use Illuminate\Database\Eloquent\Model;

class PurchaseInvoiceItem extends Model
{
    use BelongsToBranch;
    protected $fillable = [
        'purchase_invoice_id',
        'product_id',
        'product_name',
        'quantity',
        'unit',
        'unit_price',
        'tax_percent',
        'line_total',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'decimal:3',
            'unit_price' => 'decimal:2',
            'tax_percent' => 'decimal:2',
            'line_total' => 'decimal:2',
        ];
    }

    public function invoice()
    {
        return $this->belongsTo(
            PurchaseInvoice::class,
            'purchase_invoice_id'
        );
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}

