<?php

namespace App\Console\Commands;

use App\Models\ShopSubscription;
use App\Models\User;
use App\Notifications\SuperAdminEventNotification;
use Illuminate\Console\Command;

class SendSubscriptionExpiryNotifications extends Command
{
    protected $signature = 'subscriptions:expiry-reminders';

    protected $description = 'Send Super Admin reminders for subscriptions expiring in 7 days';

    public function handle(): int
    {
        $expiryDate = now()->addDays(7)->toDateString();

        $subscriptions = ShopSubscription::query()
            ->whereIn('status', ['active', 'trial'])
            ->where(function ($query) use ($expiryDate) {
                $query->whereDate('expires_at', $expiryDate)
                    ->orWhereDate('trial_ends_at', $expiryDate);
            })
            ->with('shop')
            ->get();

        $superAdmins = User::query()
            ->where('role', 'super_admin')
            ->where('is_active', true)
            ->get();

        $sentCount = 0;

        foreach ($subscriptions as $subscription) {
            $shopName = $subscription->shop?->shop_name
                ?? 'Shop #' . $subscription->shop_id;

            $notificationData = [
                'title' => 'Subscription Expiring in 7 Days',
                'message' => $shopName . ' subscription expires on ' . $expiryDate . '.',
                'url' => route(
                    'superadmin.shops.subscription',
                    $subscription->shop_id,
                    false
                ),
                'icon' => 'fas fa-hourglass-half',
                'type' => 'warning',
                'event_key' => 'subscription_expiry_7_days',
                'shop_id' => $subscription->shop_id,
                'branch_id' => null,
                'meta' => [
                    'subscription_id' => $subscription->id,
                    'shop_name' => $shopName,
                    'expiry_date' => $expiryDate,
                ],
            ];

            foreach ($superAdmins as $admin) {
                $alreadySent = $admin->notifications()
                    ->where('data->event_key', 'subscription_expiry_7_days')
                    ->where('data->meta->subscription_id', $subscription->id)
                    ->where('data->meta->expiry_date', $expiryDate)
                    ->exists();

                if ($alreadySent) {
                    continue;
                }

                $admin->notify(
                    new SuperAdminEventNotification($notificationData)
                );

                $sentCount++;
            }
        }

        $this->info("Subscription expiry reminders sent: {$sentCount}");

        return self::SUCCESS;
    }
}
