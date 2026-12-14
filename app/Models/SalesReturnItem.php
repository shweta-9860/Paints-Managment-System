<?php

namespace App\Models;

use App\Traits\BelongsToBranch;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SalesReturnItem extends Model
{
    use BelongsToBranch;

    protected $fillable = [
        'shop_id',
        'branch_id',
        'sales_return_id',
        'pos_bill_item_id',
        'product_id',
        'product_variant_id',
        'product_name',
        'variant_name',
        'sold_quantity',
        'return_quantity',
        'unit_price',
        'gst_rate',
        'cgst_amount',
        'sgst_amount',
        'igst_amount',
        'total_amount',
        'stock_status',
        'reason',
    ];

    protected $casts = [
        'sold_quantity' => 'decimal:3',
        'return_quantity' => 'decimal:3',
        'unit_price' => 'decimal:2',
        'gst_rate' => 'decimal:2',
        'cgst_amount' => 'decimal:2',
        'sgst_amount' => 'decimal:2',
        'igst_amount' => 'decimal:2',
        'total_amount' => 'decimal:2',
    ];

    public function salesReturn(): BelongsTo
    {
        return $this->belongsTo(SalesReturn::class);
    }

    public function billItem(): BelongsTo
    {
        return $this->belongsTo(POSBillItem::class, 'pos_bill_item_id');
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function variant(): BelongsTo
    {
        return $this->belongsTo(ProductVariant::class, 'product_variant_id');
    }
}
