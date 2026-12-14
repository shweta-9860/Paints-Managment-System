<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\ShopSubscription;
use App\Models\SubscriptionPlan;
use App\Models\SubscriptionUpgradeRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class SubscriptionUpgradeRequestController extends Controller
{
    /**
     * Ensure the authenticated user is a Super Admin.
     */
    private function authorizeSuperAdmin(): void
    {
        abort_unless(
            Auth::guard('superadmin')->check()
            && Auth::guard('superadmin')->user()->role === 'super_admin',
            403,
            'Unauthorized access.'
        );
    }

    /**
     * Display all shop subscription upgrade requests.
     */
    public function index(Request $request)
    {
        $this->authorizeSuperAdmin();

        $query = SubscriptionUpgradeRequest::with([
            'shop',
            'currentPlan',
            'requestedPlan',
            'reviewer',
        ])->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $upgradeRequests = $query->paginate(15)->withQueryString();

        $stats = [
            'total' => SubscriptionUpgradeRequest::count(),

            'pending' => SubscriptionUpgradeRequest::whereIn(
                'status',
                ['pending', 'payment_submitted']
            )->count(),

            'verification' => SubscriptionUpgradeRequest::where(
                'status',
                'under_verification'
            )->count(),

            'activated' => SubscriptionUpgradeRequest::where(
                'status',
                'activated'
            )->count(),

            'rejected' => SubscriptionUpgradeRequest::where(
                'status',
                'rejected'
            )->count(),
        ];

        return view('superadmin.subscriptions.upgrade-requests.index', compact(
            'upgradeRequests',
            'stats'
        ));
    }

    /**
     * Display complete details of an upgrade request.
     */
    public function show(SubscriptionUpgradeRequest $upgradeRequest)
    {
        $this->authorizeSuperAdmin();

        $upgradeRequest->load([
            'shop',
            'currentPlan',
            'requestedPlan.modules',
            'reviewer',
        ]);

        return view(
            'superadmin.subscriptions.upgrade-requests.show',
            compact('upgradeRequest')
        );
    }

    /**
     * Securely display uploaded payment proof.
     */
    public function paymentProof(SubscriptionUpgradeRequest $upgradeRequest)
    {
        $this->authorizeSuperAdmin();

        abort_unless(
            filled($upgradeRequest->payment_proof_path),
            404,
            'Payment proof not found.'
        );

        $disk = Storage::disk('local');

        abort_unless(
            $disk->exists($upgradeRequest->payment_proof_path),
            404,
            'Payment proof file does not exist.'
        );

        $path = $disk->path($upgradeRequest->payment_proof_path);

        return response()->file($path, [
            'Content-Disposition' => 'inline; filename="payment-proof"',
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, no-store',
        ]);
    }

    /**
     * Move a submitted payment request into verification.
     */
    public function markUnderVerification(
        SubscriptionUpgradeRequest $upgradeRequest
    ) {
        $this->authorizeSuperAdmin();

        DB::transaction(function () use ($upgradeRequest) {

            $lockedRequest = SubscriptionUpgradeRequest::whereKey(
                $upgradeRequest->id
            )->lockForUpdate()->firstOrFail();

            if (!in_array(
                $lockedRequest->status,
                ['pending', 'payment_submitted'],
                true
            )) {
                throw ValidationException::withMessages([
                    'status' => 'This request is not available for verification.',
                ]);
            }

            $lockedRequest->update([
                'status' => 'under_verification',
            ]);
        });

        return redirect()
            ->route('superadmin.subscription-upgrade-requests.show', $upgradeRequest)
            ->with('success', 'Payment request moved to verification successfully.');
    }

    /**
     * Approve request and activate the requested subscription.
     */
    public function approve(Request $request, SubscriptionUpgradeRequest $upgradeRequest)
    {
        $this->authorizeSuperAdmin();

        $validated = $request->validate([
            'admin_note' => ['nullable', 'string', 'max:2000'],
        ]);

        $superAdminId = Auth::guard('superadmin')->id();

        DB::transaction(function () use (
            $upgradeRequest,
            $validated,
            $superAdminId
        ) {

            $lockedRequest = SubscriptionUpgradeRequest::whereKey(
                $upgradeRequest->id
            )->lockForUpdate()->firstOrFail();

            if ($lockedRequest->status !== 'under_verification') {
                throw ValidationException::withMessages([
                    'status' => 'Only requests under verification can be approved.',
                ]);
            }

            $shop = $lockedRequest->shop()
                ->lockForUpdate()
                ->firstOrFail();

            $plan = SubscriptionPlan::whereKey(
                $lockedRequest->requested_plan_id
            )->firstOrFail();

            if (!$plan->is_active) {
                throw ValidationException::withMessages([
                    'requested_plan_id' => 'The requested subscription plan is inactive.',
                ]);
            }

            /*
            |--------------------------------------------------------------------------
            | Verify the requested amount against current plan pricing
            |--------------------------------------------------------------------------
            */

            $priceColumns = [
                'monthly' => 'monthly_price',
                'quarterly' => 'quarterly_price',
                'half_yearly' => 'half_yearly_price',
                'yearly' => 'yearly_price',
            ];

            $billingCycle = $lockedRequest->billing_cycle;

            if (!isset($priceColumns[$billingCycle])) {
                throw ValidationException::withMessages([
                    'billing_cycle' => 'Invalid billing cycle.',
                ]);
            }

            $expectedAmount = round(
                (float) $plan->{$priceColumns[$billingCycle]},
                2
            );

            $submittedAmount = round(
                (float) $lockedRequest->amount,
                2
            );

            if ($expectedAmount <= 0 || $expectedAmount !== $submittedAmount) {
                throw ValidationException::withMessages([
                    'amount' => 'The submitted payment amount does not match the current plan price. Please verify manually.',
                ]);
            }

            /*
            |--------------------------------------------------------------------------
            | Validate payment information
            |--------------------------------------------------------------------------
            */

            if (
                in_array($lockedRequest->payment_method, ['upi', 'bank_transfer'], true)
                && blank($lockedRequest->transaction_reference)
            ) {
                throw ValidationException::withMessages([
                    'transaction_reference' => 'Payment reference is missing.',
                ]);
            }

            if ($lockedRequest->payment_method === 'cash'
                && blank($lockedRequest->payment_notes)
                && blank($lockedRequest->payment_proof_path)) {
                // Cash payments can be verified manually by the Super Admin.
                // Approval itself records the verification decision.
            }

            /*
            |--------------------------------------------------------------------------
            | Calculate subscription validity
            |--------------------------------------------------------------------------
            */

            $startsAt = Carbon::now();

            $expiresAt = match ($billingCycle) {
                'monthly' => $startsAt->copy()->addMonth(),
                'quarterly' => $startsAt->copy()->addMonths(3),
                'half_yearly' => $startsAt->copy()->addMonths(6),
                'yearly' => $startsAt->copy()->addYear(),
            };

            /*
            |--------------------------------------------------------------------------
            | Cancel existing active/trial subscriptions
            |--------------------------------------------------------------------------
            */

            ShopSubscription::where('shop_id', $shop->id)
                ->whereIn('status', ['active', 'trial'])
                ->update([
                    'status' => 'cancelled',
                    'cancelled_at' => now(),
                    'updated_at' => now(),
                ]);

            /*
            |--------------------------------------------------------------------------
            | Create new active subscription
            |--------------------------------------------------------------------------
            */

            $subscription = ShopSubscription::create([
                'shop_id' => $shop->id,
                'subscription_plan_id' => $plan->id,
                'billing_cycle' => $billingCycle,
                'amount' => $expectedAmount,
                'starts_at' => $startsAt,
                'expires_at' => $expiresAt,
                'status' => 'active',
                'is_trial' => false,
                'trial_ends_at' => null,
                'cancelled_at' => null,
                'notes' => 'Activated through Upgrade Request #' . $lockedRequest->id,
            ]);

            /*
            |--------------------------------------------------------------------------
            | Mark upgrade request as activated
            |--------------------------------------------------------------------------
            */

            $lockedRequest->update([
                'status' => 'activated',
                'admin_note' => $validated['admin_note'] ?? null,
                'reviewed_by' => $superAdminId,
                'reviewed_at' => now(),
            ]);
        });

        return redirect()
            ->route('superadmin.subscription-upgrade-requests.show', $upgradeRequest)
            ->with('success', 'Payment verified and subscription activated successfully.');
    }

    /**
     * Reject an upgrade request.
     */
    public function reject(Request $request, SubscriptionUpgradeRequest $upgradeRequest)
    {
        $this->authorizeSuperAdmin();

        $validated = $request->validate([
            'admin_note' => ['required', 'string', 'min:3', 'max:2000'],
        ]);

        DB::transaction(function () use (
            $upgradeRequest,
            $validated
        ) {

            $lockedRequest = SubscriptionUpgradeRequest::whereKey(
                $upgradeRequest->id
            )->lockForUpdate()->firstOrFail();

            if (!in_array(
                $lockedRequest->status,
                ['pending', 'payment_submitted', 'under_verification'],
                true
            )) {
                throw ValidationException::withMessages([
                    'status' => 'This request cannot be rejected.',
                ]);
            }

            $lockedRequest->update([
                'status' => 'rejected',
                'admin_note' => $validated['admin_note'],
                'reviewed_by' => Auth::guard('superadmin')->id(),
                'reviewed_at' => now(),
            ]);
        });

        return redirect()
            ->route('superadmin.subscription-upgrade-requests.index')
            ->with('success', 'Upgrade request rejected successfully.');
    }
}
