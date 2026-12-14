<?php

namespace App\Http\Middleware;

use App\Models\ShopSubscription;
use App\Notifications\SubscriptionExpiredNotification;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Symfony\Component\HttpFoundation\Response;

class CheckSubscriptionExpiry
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        // Skip guests and users without a shop.
        if (!$user || !$user->shop_id) {
            return $next($request);
        }

        $now = Carbon::now('Asia/Kolkata');

        // Check active and trial subscriptions of this shop.
        $subscriptions = ShopSubscription::with([
                'shop.mainAdmin',
                'plan',
            ])
            ->where('shop_id', $user->shop_id)
            ->whereIn('status', ['active', 'trial'])
            ->get();

        foreach ($subscriptions as $subscription) {

            // Use trial_ends_at for trial subscriptions.
            $expiryDate = $subscription->is_trial
                ? ($subscription->trial_ends_at ?? $subscription->expires_at)
                : $subscription->expires_at;

            // Do not expire subscriptions without an expiry date.
            if (!$expiryDate || $expiryDate->greaterThan($now)) {
                continue;
            }

            // Mark subscription as expired.
            $subscription->update([
                'status' => 'expired',
            ]);

            $shop = $subscription->shop;

            if (!$shop || !$shop->is_active) {
                continue;
            }

            // Notify only the active Main Admin.
            $mainAdmin = $shop->mainAdmin;

            if (!$mainAdmin || !$mainAdmin->is_active) {
                continue;
            }

            // Prevent duplicate expiry notifications.
            $alreadyNotified = $mainAdmin->notifications()
                ->where('type', SubscriptionExpiredNotification::class)
                ->where('data->subscription_id', $subscription->id)
                ->exists();

            if ($alreadyNotified) {
                continue;
            }

            $mainAdmin->notify(
                new SubscriptionExpiredNotification($subscription)
            );
        }

        return $next($request);
    }
}
