<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SubscriptionPlan extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'description',
        'monthly_price',
        'quarterly_price',
        'half_yearly_price',
        'yearly_price',
        'trial_days',
        'max_users',
        'max_branches',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'monthly_price' => 'decimal:2',
            'quarterly_price' => 'decimal:2',
            'half_yearly_price' => 'decimal:2',
            'yearly_price' => 'decimal:2',
            'trial_days' => 'integer',
            'max_users' => 'integer',
            'max_branches' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function modules(): HasMany
    {
        return $this->hasMany(SubscriptionPlanModule::class);
    }

    public function subscriptions(): HasMany
    {
        return $this->hasMany(ShopSubscription::class);
    }

    public function upgradeRequests(): HasMany
    {
        return $this->hasMany(
            SubscriptionUpgradeRequest::class,
            'requested_plan_id'
        );
    }
}
