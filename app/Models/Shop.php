<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Shop extends Model
{
    protected $fillable = [
        'shop_name',
        'legal_name',
        'gstin',
        'phone',
        'email',
        'address',
        'city',
        'state',
        'pincode',
        'logo',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    /**
     * Shop branches.
     */
    public function branches(): HasMany
    {
        return $this->hasMany(Branch::class);
    }

    /**
     * All users belonging to this shop.
     */
    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    /**
     * Main shop owner / administrator.
     */
    public function mainAdmin(): HasOne
    {
        return $this->hasOne(User::class)
            ->where('role', 'main_admin');
    }

    /**
     * All subscriptions belonging to this shop.
     */
    public function subscriptions(): HasMany
    {
        return $this->hasMany(ShopSubscription::class);
    }

    /**
     * Current active or trial subscription.
     */
    public function currentSubscription(): HasOne
    {
        return $this->hasOne(ShopSubscription::class)
            ->whereIn('status', ['active', 'trial'])
            ->latestOfMany();
    }

    /**
     * All subscription upgrade requests.
     */
    public function subscriptionUpgradeRequests(): HasMany
    {
        return $this->hasMany(SubscriptionUpgradeRequest::class);
    }
}
