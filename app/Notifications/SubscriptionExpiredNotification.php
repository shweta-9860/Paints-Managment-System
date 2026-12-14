<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class SubscriptionExpiredNotification extends Notification
{
    use Queueable;

    protected $subscription;

    public function __construct($subscription)
    {
        $this->subscription = $subscription;
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        $shopName = $this->subscription->shop->shop_name
            ?? 'Your Shop';

        $planName = $this->subscription->plan->name
            ?? 'Subscription Plan';

        $expiry = $this->subscription->is_trial
            ? ($this->subscription->trial_ends_at
                ?? $this->subscription->expires_at)
            : $this->subscription->expires_at;

        $expiryDate = $expiry
            ? $expiry->format('d M Y')
            : '';

        return [
            'title' => 'Subscription Expired',
            'message' => $planName . ' subscription for '
                . $shopName . ' expired on ' . $expiryDate
                . '. Please contact Super Admin to renew your subscription.',
            'subscription_id' => $this->subscription->id,
            'shop_id' => $this->subscription->shop_id,
            'shop_name' => $shopName,
            'plan_name' => $planName,
            'expires_at' => $expiryDate,
            'url' => null,
        ];
    }
}