<?php

namespace App\Http\Controllers;

use App\Models\ShopSubscription;
use App\Models\SubscriptionPlan;
use App\Models\SubscriptionUpgradeRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class SubscriptionUpgradeRequestController extends Controller
{
    /**
     * Ensure that only the Shop Main Admin can manage upgrade requests.
     */
    private function authorizeShopAdmin(): int
    {
        $user = auth()->user();

        abort_unless(
            $user
            && $user->role === 'main_admin'
            
            && $user->shop_id,
            403,
            'Only the Shop Admin can manage subscription upgrade requests.'
        );

        return (int) $user->shop_id;
    }

    /**
     * Display subscription details and upgrade request history.
     */
    public function index()
    {
        $shopId = $this->authorizeShopAdmin();

        $currentSubscription = ShopSubscription::with('plan')
            ->where('shop_id', $shopId)
            ->whereIn('status', ['active', 'trial'])
            ->where('starts_at', '<=', now())
            ->where(function ($query) {
                $query->whereNull('expires_at')
                    ->orWhere('expires_at', '>', now());
            })
            ->latest('id')
            ->first();

        $upgradeRequests = SubscriptionUpgradeRequest::with([
            'currentPlan',
            'requestedPlan',
            'reviewer',
        ])
            ->where('shop_id', $shopId)
            ->latest()
            ->get();

        $pendingRequest = SubscriptionUpgradeRequest::where('shop_id', $shopId)
            ->whereIn('status', [
                'pending',
                'payment_submitted',
                'under_verification',
            ])
            ->latest()
            ->first();

        return view('subscription-upgrades.index', compact(
            'currentSubscription',
            'upgradeRequests',
            'pendingRequest'
        ));
    }

    /**
     * Show the upgrade request form.
     */
    public function create()
    {
        $shopId = $this->authorizeShopAdmin();

        $pendingRequest = SubscriptionUpgradeRequest::where('shop_id', $shopId)
            ->whereIn('status', [
                'pending',
                'payment_submitted',
                'under_verification',
            ])
            ->exists();

        if ($pendingRequest) {
            return redirect()
                ->route('subscription-upgrades.index')
                ->with('warning', 'You already have a pending upgrade request.');
        }

        $currentSubscription = ShopSubscription::with('plan')
            ->where('shop_id', $shopId)
            ->whereIn('status', ['active', 'trial'])
            ->where('starts_at', '<=', now())
            ->where(function ($query) {
                $query->whereNull('expires_at')
                    ->orWhere('expires_at', '>', now());
            })
            ->latest('id')
            ->first();

        $plans = SubscriptionPlan::where('is_active', true)
            ->with('modules')
            ->orderBy('monthly_price')
            ->get();

        return view('subscription-upgrades.create', compact(
            'currentSubscription',
            'plans'
        ));
    }

    /**
     * Submit an upgrade request with manual payment details.
     */
    public function store(Request $request)
    {
        $shopId = $this->authorizeShopAdmin();

        $hasPendingRequest = SubscriptionUpgradeRequest::where('shop_id', $shopId)
            ->whereIn('status', [
                'pending',
                'payment_submitted',
                'under_verification',
            ])
            ->exists();

        if ($hasPendingRequest) {
            return redirect()
                ->route('subscription-upgrades.index')
                ->with('warning', 'You already have a pending upgrade request.');
        }

        $validated = $request->validate([
            'requested_plan_id' => [
                'required',
                'integer',
                'exists:subscription_plans,id',
            ],
            'billing_cycle' => [
                'required',
                'in:monthly,quarterly,half_yearly,yearly',
            ],
            'payment_method' => [
                'required',
                'in:upi,cash,bank_transfer',
            ],
            'transaction_reference' => [
                'nullable',
                'string',
                'max:150',
                'required_if:payment_method,upi,bank_transfer',
            ],
            'payment_date' => [
                'required',
                'date',
                'before_or_equal:today',
            ],
            'payment_proof' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],
            'payment_notes' => [
                'nullable',
                'string',
                'max:1000',
            ],
            'request_note' => [
                'nullable',
                'string',
                'max:1000',
            ],
        ]);

        $plan = SubscriptionPlan::where('is_active', true)
            ->findOrFail($validated['requested_plan_id']);

        $priceColumns = [
            'monthly' => 'monthly_price',
            'quarterly' => 'quarterly_price',
            'half_yearly' => 'half_yearly_price',
            'yearly' => 'yearly_price',
        ];

        $amount = (float) $plan->{$priceColumns[$validated['billing_cycle']]};

        if ($amount <= 0) {
            throw ValidationException::withMessages([
                'requested_plan_id' => 'The selected plan does not have a valid price for this billing cycle.',
            ]);
        }

        $currentSubscription = ShopSubscription::where('shop_id', $shopId)
            ->whereIn('status', ['active', 'trial'])
            ->where('starts_at', '<=', now())
            ->where(function ($query) {
                $query->whereNull('expires_at')
                    ->orWhere('expires_at', '>', now());
            })
            ->latest('id')
            ->first();

        if (
            $currentSubscription
            && (int) $currentSubscription->subscription_plan_id === (int) $plan->id
        ) {
            throw ValidationException::withMessages([
                'requested_plan_id' => 'You are already using this subscription plan.',
            ]);
        }

        $proofPath = $request->file('payment_proof')
            ->store('subscription-upgrade-proofs', 'local');

        try {
            DB::transaction(function () use (
                $shopId,
                $currentSubscription,
                $plan,
                $validated,
                $amount,
                $proofPath
            ) {
                SubscriptionUpgradeRequest::create([
                    'shop_id' => $shopId,
                    'current_plan_id' => $currentSubscription?->subscription_plan_id,
                    'requested_plan_id' => $plan->id,
                    'billing_cycle' => $validated['billing_cycle'],
                    'amount' => $amount,
                    'payment_method' => $validated['payment_method'],
                    'transaction_reference' => $validated['transaction_reference'] ?? null,
                    'payment_date' => $validated['payment_date'],
                    'payment_proof_path' => $proofPath,
                    'payment_notes' => $validated['payment_notes'] ?? null,
                    'request_note' => $validated['request_note'] ?? null,
                    'submitted_at' => now(),
                    'status' => 'payment_submitted',
                ]);
            });
        } catch (\Throwable $exception) {
            Storage::disk('local')->delete($proofPath);

            throw $exception;
        }

        return redirect()
            ->route('subscription-upgrades.index')
            ->with('success', 'Upgrade request submitted successfully. Your payment is pending verification.');
    }
}
