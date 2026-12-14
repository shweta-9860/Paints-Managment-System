<?php

namespace App\Console\Commands;

use App\Models\ShopSubscription;
use App\Notifications\SubscriptionExpiryReminder;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;

class SendSubscriptionExpiryReminders extends Command
{
    protected $signature = 'subscriptions:expiry-reminders';

    protected $description = 'Send subscription expiry reminders five days before expiry and expire old subscriptions';

    public function handle(): int
    {
        $today = Carbon::today('Asia/Kolkata');
        $todayDate = $today->toDateString();

        /*
         * Use trial_ends_at for trial subscriptions.
         * Use expires_at for normal subscriptions.
         */
        $effectiveExpiry = "
            COALESCE(
                CASE
                    WHEN is_trial = 1 THEN trial_ends_at
                    ELSE NULL
                END,
                expires_at
            )
        ";

        /*
         * Step 1: Mark expired subscriptions.
         */
        $expiredCount = ShopSubscription::whereIn('status', [
                'active',
                'trial',
            ])
            ->whereRaw("DATE($effectiveExpiry) < ?", [$todayDate])
            ->update([
                'status' => 'expired',
                'updated_at' => now(),
            ]);

        /*
         * Step 2: Find subscriptions expiring exactly five days from today.
         */
        $reminderDate = $today->copy()
            ->addDays(5)
            ->toDateString();

        $reminderCount = 0;

        ShopSubscription::with([
                'shop.mainAdmin',
                'plan',
            ])
            ->whereIn('status', ['active', 'trial'])
            ->whereRaw("DATE($effectiveExpiry) = ?", [$reminderDate])
            ->whereDate('starts_at', '<=', $todayDate)
            ->chunkById(100, function ($subscriptions) use (
                &$reminderCount,
                $todayDate
            ) {
                foreach ($subscriptions as $subscription) {

                    $shop = $subscription->shop;

                    if (!$shop || !$shop->is_active) {
                        continue;
                    }

                    /*
                     * Get the shop main administrator.
                     */
                    $mainAdmin = $shop->mainAdmin;

                    if (!$mainAdmin || !$mainAdmin->is_active) {
                        continue;
                    }

                    /*
                     * Prevent duplicate reminders.
                     */
                    $alreadyNotified = $mainAdmin->notifications()
                        ->where('type', SubscriptionExpiryReminder::class)
                        ->where('data->subscription_id', $subscription->id)
                        ->exists();

                    if ($alreadyNotified) {
                        continue;
                    }

                    /*
                     * Send database notification.
                     */
                    $mainAdmin->notify(
                        new SubscriptionExpiryReminder($subscription)
                    );

                    $reminderCount++;
                }
            });

        $this->info('Subscription expiry reminder process completed.');
        $this->info('Today: ' . $todayDate);
        $this->info('Reminder date: ' . $reminderDate);
        $this->info('Expired subscriptions: ' . $expiredCount);
        $this->info('Expiry reminders sent: ' . $reminderCount);

        return self::SUCCESS;
    }
}
