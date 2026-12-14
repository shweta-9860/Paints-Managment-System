<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SubscriptionUpgradeRequest extends Model
{
    protected $fillable = [
        'shop_id',
        'current_plan_id',
        'requested_plan_id',
        'billing_cycle',
        'amount',
        'payment_method',
        'transaction_reference',
        'payment_date',
        'payment_proof_path',
        'payment_notes',
        'submitted_at',
        'status',
        'request_note',
        'admin_note',
        'reviewed_by',
        'reviewed_at',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'payment_date' => 'date',
        'submitted_at' => 'datetime',
        'reviewed_at' => 'datetime',
    ];

    public function shop(): BelongsTo
    {
        return $this->belongsTo(Shop::class);
    }

    public function currentPlan(): BelongsTo
    {
        return $this->belongsTo(
            SubscriptionPlan::class,
            'current_plan_id'
        );
    }

    public function requestedPlan(): BelongsTo
    {
        return $this->belongsTo(
            SubscriptionPlan::class,
            'requested_plan_id'
        );
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'reviewed_by'
        );
    }
}
