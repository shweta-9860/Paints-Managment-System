<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Shop;
use App\Models\ShopSubscription;
use App\Models\SubscriptionPlan;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ShopSubscriptionController extends Controller
{
    /**
     * Show subscription assignment page for a shop.
     */
    public function edit(Shop $shop)
    {
        $plans = SubscriptionPlan::where('is_active', true)
            ->with('modules')
            ->orderBy('name')
            ->get();

        $latestSubscription = ShopSubscription::with('plan')
            ->where('shop_id', $shop->id)
            ->latest('id')
            ->first();

        return view('superadmin.shops.subscription', compact(
            'shop',
            'plans',
            'latestSubscription'
        ));
    }

    /**
     * Assign or upgrade a shop subscription.
     */
    public function update(Request $request, Shop $shop)
    {
        $validated = $request->validate([
            'subscription_plan_id' => [
                'required',
                'integer',
                'exists:subscription_plans,id',
            ],
            'billing_cycle' => [
                'required',
                'in:monthly,quarterly,half_yearly,yearly',
            ],
            'starts_at' => [
                'required',
                'date',
            ],
            'expires_at' => [
                'nullable',
                'date',
                'after:starts_at',
            ],
            'status' => [
                'required',
                'in:active,trial',
            ],
            'notes' => [
                'nullable',
                'string',
                'max:1000',
            ],
        ]);

        $plan = SubscriptionPlan::where('is_active', true)
            ->findOrFail($validated['subscription_plan_id']);

        $startsAt = Carbon::parse($validated['starts_at'])
            ->startOfDay();

        $priceColumns = [
            'monthly' => 'monthly_price',
            'quarterly' => 'quarterly_price',
            'half_yearly' => 'half_yearly_price',
            'yearly' => 'yearly_price',
        ];

        $priceColumn = $priceColumns[$validated['billing_cycle']];

        $amount = (float) $plan->{$priceColumn};

        /*
         * Calculate subscription expiry date.
         */
        if ($validated['status'] === 'trial') {

            if ((int) $plan->trial_days <= 0) {
                throw ValidationException::withMessages([
                    'status' => 'The selected plan does not have trial days configured.',
                ]);
            }

            $trialEndsAt = $startsAt->copy()
                ->addDays((int) $plan->trial_days)
                ->endOfDay();

            $expiresAt = $trialEndsAt->copy();

            $amount = 0;

        } else {

            $trialEndsAt = null;

            if (!empty($validated['expires_at'])) {

                // Use custom expiry date until the end of that day.
                $expiresAt = Carbon::parse($validated['expires_at'])
                    ->endOfDay();

            } else {

                // Automatically calculate expiry based on billing cycle.
                $expiry = $startsAt->copy();

                $expiresAt = match ($validated['billing_cycle']) {
                    'monthly' => $expiry->addMonth(),
                    'quarterly' => $expiry->addMonths(3),
                    'half_yearly' => $expiry->addMonths(6),
                    'yearly' => $expiry->addYear(),
                };

                $expiresAt->endOfDay();
            }
        }

        /*
         * Save subscription assignment.
         */
        DB::transaction(function () use (
            $shop,
            $plan,
            $validated,
            $startsAt,
            $expiresAt,
            $trialEndsAt,
            $amount
        ) {

            $existingSubscriptions = ShopSubscription::where(
                'shop_id',
                $shop->id
            )->whereIn('status', ['active', 'trial']);

            // An immediate assignment replaces existing active and scheduled plans.
            if ($startsAt->lte(now())) {

                $existingSubscriptions->update([
                    'status' => 'cancelled',
                    'cancelled_at' => now(),
                    'updated_at' => now(),
                ]);

            } else {

                // A future assignment replaces only later scheduled assignments.
                $existingSubscriptions
                    ->where('starts_at', '>=', $startsAt)
                    ->update([
                        'status' => 'cancelled',
                        'cancelled_at' => now(),
                        'updated_at' => now(),
                    ]);
            }

            ShopSubscription::create([
                'shop_id' => $shop->id,
                'subscription_plan_id' => $plan->id,
                'billing_cycle' => $validated['billing_cycle'],
                'amount' => $amount,
                'starts_at' => $startsAt,
                'expires_at' => $expiresAt,
                'status' => $validated['status'],
                'is_trial' => $validated['status'] === 'trial',
                'trial_ends_at' => $trialEndsAt,
                'notes' => $validated['notes'] ?? null,
            ]);
        });

        return redirect()
            ->route('superadmin.shops.index')
            ->with('success', 'Subscription plan assigned successfully.');
    }
}
