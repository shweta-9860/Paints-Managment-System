<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\SubscriptionPlan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class SubscriptionPlanController extends Controller
{
    /**
     * Available modules for subscription plans.
     */
    private function availableModules(): array
    {
        return [
            'dashboard' => 'Dashboard',
            'brands' => 'Brands',
            'paint_finishes' => 'Paint Finishes',
            'colour_shades' => 'Colour Shades',
            'categories' => 'Categories',
            'products' => 'Products',
            'customers' => 'Customers',
            'inventory' => 'Inventory',
            'stock_adjustments' => 'Stock Adjustments',
            'suppliers' => 'Suppliers',
            'supplier_payments' => 'Supplier Payments',
            'purchase_invoices' => 'Purchase Invoices',
            'purchase_returns' => 'Purchase Returns',
            'stock_counts' => 'Stock Counts',
            'barcodes' => 'Barcodes',
            'paint_calculator' => 'Paint Calculator',
            'pos_billing' => 'POS Billing',
            'sales_returns' => 'Sales Returns',
            'expenses' => 'Expenses',
            'accounting' => 'Accounting',
            'reports' => 'Reports',
            'contractors' => 'Contractors',
            'quotations' => 'Quotations',
            'notifications' => 'Notifications',
        ];
    }

    /**
     * Display subscription plans.
     */
    public function index()
    {
        $plans = SubscriptionPlan::withCount([
            'modules',
            'subscriptions',
        ])
            ->latest()
            ->paginate(15);

        return view('superadmin.subscriptions.plans.index', compact('plans'));
    }

    /**
     * Show create plan form.
     */
    public function create()
    {
        $modules = $this->availableModules();

        return view('superadmin.subscriptions.plans.create', compact('modules'));
    }

    /**
     * Store a new subscription plan.
     */
    public function store(Request $request)
    {
        $modules = array_keys($this->availableModules());

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                'unique:subscription_plans,name',
            ],
            'description' => [
                'nullable',
                'string',
                'max:1000',
            ],
            'monthly_price' => ['required', 'numeric', 'min:0'],
            'quarterly_price' => ['required', 'numeric', 'min:0'],
            'half_yearly_price' => ['required', 'numeric', 'min:0'],
            'yearly_price' => ['required', 'numeric', 'min:0'],
            'trial_days' => ['required', 'integer', 'min:0', 'max:365'],
            'max_users' => ['nullable', 'integer', 'min:1'],
            'max_branches' => ['nullable', 'integer', 'min:1'],
            'is_active' => ['nullable', 'boolean'],
            'modules' => ['required', 'array', 'min:1'],
            'modules.*' => ['required', 'string', Rule::in($modules)],
        ]);

        DB::transaction(function () use ($validated, $request) {
            $plan = SubscriptionPlan::create([
                'name' => $validated['name'],
                'slug' => Str::slug($validated['name']),
                'description' => $validated['description'] ?? null,
                'monthly_price' => $validated['monthly_price'],
                'quarterly_price' => $validated['quarterly_price'],
                'half_yearly_price' => $validated['half_yearly_price'],
                'yearly_price' => $validated['yearly_price'],
                'trial_days' => $validated['trial_days'],
                'max_users' => $validated['max_users'] ?? null,
                'max_branches' => $validated['max_branches'] ?? null,
                'is_active' => $request->boolean('is_active'),
            ]);

            $plan->modules()->createMany(
                collect($validated['modules'])
                    ->map(fn ($module) => ['module_key' => $module])
                    ->all()
            );
        });

        return redirect()
            ->route('superadmin.subscription-plans.index')
            ->with('success', 'Subscription plan created successfully.');
    }

    /**
     * Show edit plan form.
     */
    public function edit(SubscriptionPlan $subscriptionPlan)
    {
        $modules = $this->availableModules();

        $selectedModules = $subscriptionPlan->modules()
            ->pluck('module_key')
            ->toArray();

        return view(
            'superadmin.subscriptions.plans.edit',
            compact('subscriptionPlan', 'modules', 'selectedModules')
        );
    }

    /**
     * Update an existing subscription plan.
     */
    public function update(Request $request, SubscriptionPlan $subscriptionPlan)
    {
        $modules = array_keys($this->availableModules());

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('subscription_plans', 'name')
                    ->ignore($subscriptionPlan->id),
            ],
            'description' => ['nullable', 'string', 'max:1000'],
            'monthly_price' => ['required', 'numeric', 'min:0'],
            'quarterly_price' => ['required', 'numeric', 'min:0'],
            'half_yearly_price' => ['required', 'numeric', 'min:0'],
            'yearly_price' => ['required', 'numeric', 'min:0'],
            'trial_days' => ['required', 'integer', 'min:0', 'max:365'],
            'max_users' => ['nullable', 'integer', 'min:1'],
            'max_branches' => ['nullable', 'integer', 'min:1'],
            'is_active' => ['nullable', 'boolean'],
            'modules' => ['required', 'array', 'min:1'],
            'modules.*' => ['required', 'string', Rule::in($modules)],
        ]);

        DB::transaction(function () use ($validated, $request, $subscriptionPlan) {
            $subscriptionPlan->update([
                'name' => $validated['name'],
                'slug' => Str::slug($validated['name']),
                'description' => $validated['description'] ?? null,
                'monthly_price' => $validated['monthly_price'],
                'quarterly_price' => $validated['quarterly_price'],
                'half_yearly_price' => $validated['half_yearly_price'],
                'yearly_price' => $validated['yearly_price'],
                'trial_days' => $validated['trial_days'],
                'max_users' => $validated['max_users'] ?? null,
                'max_branches' => $validated['max_branches'] ?? null,
                'is_active' => $request->boolean('is_active'),
            ]);

            $subscriptionPlan->modules()->delete();

            $subscriptionPlan->modules()->createMany(
                collect($validated['modules'])
                    ->map(fn ($module) => ['module_key' => $module])
                    ->all()
            );
        });

        return redirect()
            ->route('superadmin.subscription-plans.index')
            ->with('success', 'Subscription plan updated successfully.');
    }

    /**
     * Delete a subscription plan.
     */
    public function destroy(SubscriptionPlan $subscriptionPlan)
    {
        if ($subscriptionPlan->subscriptions()->exists()) {
            return back()->with(
                'error',
                'This plan cannot be deleted because it has subscription history. Deactivate it instead.'
            );
        }

        if ($subscriptionPlan->upgradeRequests()->exists()) {
            return back()->with(
                'error',
                'This plan cannot be deleted because upgrade requests are linked to it.'
            );
        }

        $subscriptionPlan->delete();

        return redirect()
            ->route('superadmin.subscription-plans.index')
            ->with('success', 'Subscription plan deleted successfully.');
    }

    /**
     * Toggle plan active status.
     */
    public function toggleStatus(SubscriptionPlan $subscriptionPlan)
    {
        $subscriptionPlan->update([
            'is_active' => !$subscriptionPlan->is_active,
        ]);

        return back()->with(
            'success',
            'Subscription plan status updated successfully.'
        );
    }
}
