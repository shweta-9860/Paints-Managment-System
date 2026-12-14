<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class POSBillItem extends Model
{
    protected $table = 'pos_bill_items';

    protected $fillable = [
        'pos_bill_id',
        'product_id',
        'product_variant_id',
        'product_name',
        'variant_name',
        'sku',
        'barcode',
        'hsn_code',
        'unit',
        'quantity',
        'mrp',
        'unit_price',
        'gross_amount',
        'discount_type',
        'discount_value',
        'discount_amount',
        'taxable_amount',
        'gst_rate',
        'cgst_amount',
        'sgst_amount',
        'igst_amount',
        'total_amount',
    ];

    protected $casts = [
        'quantity' => 'decimal:3',
        'mrp' => 'decimal:2',
        'unit_price' => 'decimal:2',
        'gross_amount' => 'decimal:2',
        'discount_value' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'taxable_amount' => 'decimal:2',
        'gst_rate' => 'decimal:2',
        'cgst_amount' => 'decimal:2',
        'sgst_amount' => 'decimal:2',
        'igst_amount' => 'decimal:2',
        'total_amount' => 'decimal:2',
    ];

    public function bill(): BelongsTo
    {
        return $this->belongsTo(POSBill::class, 'pos_bill_id');
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

    public function variant(): BelongsTo
    {
        return $this->belongsTo(
            ProductVariant::class,
            'product_variant_id'
        );
    }
}
