<?php

namespace App\Models;

use App\Traits\BelongsToBranch;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ShopSetting extends Model
{
    use BelongsToBranch;
    protected $fillable = [
        'shop_id',
        'gst_rate',
        'gst_enabled',
        'invoice_prefix',
        'invoice_sequence',
        'currency_code',
        'currency_symbol',
        'financial_year',
        'default_payment_method',
        'show_gst_on_invoice',
        'show_logo_on_invoice',
    ];

    protected function casts(): array
    {
        return [
            'gst_rate' => 'decimal:2',
            'gst_enabled' => 'boolean',
            'show_gst_on_invoice' => 'boolean',
            'show_logo_on_invoice' => 'boolean',
        ];
    }

    public function shop(): BelongsTo
    {
        return $this->belongsTo(Shop::class);
    }

public function setting()
{
    return $this->hasOne(ShopSetting::class);
}

}

