<?php

namespace App\Http\Middleware;

use App\Models\ShopSubscription;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserModulePermission
{
    /**
     * Map route names to existing individual user permission keys.
     */
    private function getModuleFromRoute(?string $routeName): ?string
    {
        if (!$routeName) {
            return null;
        }

        if ($routeName === 'dashboard') {
            return 'dashboard';
        }

        $routeMappings = [
            'brands.' => 'brands',
            'categories.' => 'categories',

            'products.' => 'products',
            'product-batches.' => 'products',

            'customers.' => 'customers',

            'inventory.' => 'inventory',
            'stock-adjustments.' => 'stock_adjustments',
            'stock-counts.' => 'stock_counts',

            'suppliers.' => 'suppliers',
            'supplier-payments.' => 'suppliers',

            'purchase-invoices.' => 'purchases',
            'purchase-returns.' => 'purchases',

            'paint-finishes.' => 'paint_finishes',
            'colour-shades.' => 'colour_shades',
            'colour-mixing-formulas.' => 'colour_mixing',

            'pos-billing.' => 'pos',
            'sales-returns.' => 'sales_returns',

            'expenses.' => 'expenses',
            'accounting.' => 'accounting',
            'reports.' => 'reports',

            'contractors.' => 'contractors',
            'quotations.' => 'quotations',

            'notifications.' => 'notifications',
        ];

        foreach ($routeMappings as $prefix => $module) {
            if (str_starts_with($routeName, $prefix)) {
                return $module;
            }
        }

        if (
            $routeName === 'barcodes.index' ||
            $routeName === 'stock-valuation.index' ||
            $routeName === 'low-stock.index' ||
            $routeName === 'paint-calculator.index'
        ) {
            return match ($routeName) {
                'barcodes.index' => 'products',
                'stock-valuation.index',
                'low-stock.index' => 'inventory',
                'paint-calculator.index' => 'paint_calculator',
                default => null,
            };
        }

        return null;
    }

    /**
     * Map route names to Subscription Plan module keys.
     */
    private function getPlanModuleFromRoute(
        ?string $routeName,
        ?string $moduleKey
    ): ?string {

        if (!$routeName) {
            return $moduleKey;
        }

        if (
            $routeName === 'barcodes.index' ||
            $routeName === 'products.barcode' ||
            $routeName === 'products.variants.barcode'
        ) {
            return 'barcodes';
        }

        if (str_starts_with($routeName, 'purchase-invoices.')) {
            return 'purchase_invoices';
        }

        if (str_starts_with($routeName, 'purchase-returns.')) {
            return 'purchase_returns';
        }

        if (
            str_starts_with($routeName, 'supplier-payments.') ||
            $routeName === 'suppliers.outstanding'
        ) {
            return 'supplier_payments';
        }

        if (str_starts_with($routeName, 'colour-mixing-formulas.')) {
            return 'colour_mixing_formulas';
        }

        if (str_starts_with($routeName, 'pos-billing.')) {
            return 'pos_billing';
        }

        return $moduleKey;
    }

    /**
     * Get the latest applicable subscription for the shop.
     */
    private function getCurrentSubscription(int $shopId): ?ShopSubscription
    {
        return ShopSubscription::with(['plan.modules'])
            ->where('shop_id', $shopId)
            ->where('starts_at', '<=', now())
            ->orderByDesc('starts_at')
            ->orderByDesc('id')
            ->first();
    }

    /**
     * Check whether the current subscription includes a module.
     */
    private function shopHasModule(
        int $shopId,
        string $moduleKey
    ): bool {

        $subscription = $this->getCurrentSubscription($shopId);

        if (!$subscription) {
            return false;
        }

        if (!in_array($subscription->status, ['active', 'trial'], true)) {
            return false;
        }

        if (!$subscription->plan || !$subscription->plan->is_active) {
            return false;
        }

        if (
            $subscription->expires_at &&
            $subscription->expires_at->lte(now())
        ) {
            return false;
        }

        if (
            $subscription->status === 'trial' &&
            $subscription->trial_ends_at &&
            $subscription->trial_ends_at->lte(now())
        ) {
            return false;
        }

        $planModules = $subscription->plan->modules
            ->pluck('module_key')
            ->all();

        return in_array($moduleKey, $planModules, true);
    }

    /**
     * Routes accessible without individual module permissions.
     */
    private function isAllowedAccountRoute(?string $routeName): bool
    {
        $allowedRoutes = [
            'login',
            'login.store',
            'logout',

            'password.request',
            'password.email',
            'password.reset',
            'password.store',
            'password.change',
            'password.update',

            'settings.index',

            'two-factor.challenge',
            'two-factor.verify',
            'two-factor.settings',
            'two-factor.setup',
            'two-factor.confirm',
            'two-factor.disable',
            'two-factor.recovery-codes',
        ];

        return in_array($routeName, $allowedRoutes, true);
    }

    /**
     * Check individual branch_user permission.
     */
    private function hasIndividualPermission(
        $user,
        ?string $permissionModule
    ): bool {

        if (!$permissionModule) {
            return false;
        }

        return $user->modulePermissions()
            ->where('module_key', $permissionModule)
            ->exists();
    }

    public function handle(
        Request $request,
        Closure $next,
        ?string $module = null
    ): Response {

        $routeName = $request->route()?->getName();

        // Super Admin routes use a separate authentication guard.
        if (
            $routeName &&
            str_starts_with($routeName, 'superadmin.')
        ) {
            return $next($request);
        }

        $user = Auth::guard('web')->user();

        // Guests must be handled by the authentication middleware.
        if (!$user) {
            return $next($request);
        }

        // Account and security routes are always accessible.
        if ($this->isAllowedAccountRoute($routeName)) {
            return $next($request);
        }

        // Root URL only redirects to the dashboard.
        if ($request->path() === '/') {
            return $next($request);
        }

        // Subscription management routes are accessible
        // to Shop Admin even without an assigned plan.
        $subscriptionManagementRoutes = [
            'subscription-upgrades.index',
            'subscription-upgrades.create',
            'subscription-upgrades.store',
        ];

        if (
            $user->role === 'main_admin' &&
            in_array($routeName, $subscriptionManagementRoutes, true)
        ) {
            return $next($request);
        }

        // Individual permission module.
        $permissionModule = $module ?: $this->getModuleFromRoute($routeName);

        // Subscription plan module.
        $planModule = $this->getPlanModuleFromRoute(
            $routeName,
            $permissionModule
        );

        // Unknown routes are denied to branch_user accounts.
        if (!$planModule) {
            if ($user->role === 'branch_user') {
                abort(
                    403,
                    'You do not have permission to access this page.'
                );
            }

            return $next($request);
        }

        // Find the latest applicable subscription.
        $subscription = $user->shop_id
            ? $this->getCurrentSubscription((int) $user->shop_id)
            : null;

        // No subscription assigned:
        // Shop Admin and Branch Admin get all modules.
        // Branch User still needs individual permission.
        if (!$subscription) {

            if ($user->role !== 'branch_user') {
                return $next($request);
            }

            if (!$this->hasIndividualPermission($user, $permissionModule)) {
                abort(
                    403,
                    'You do not have permission to access this module.'
                );
            }

            return $next($request);
        }

        // Subscription exists: check plan module access.
        if (
            !$user->shop_id ||
            !$this->shopHasModule(
                (int) $user->shop_id,
                $planModule
            )
        ) {
            $message = 'This module is not included in your current subscription plan. Please contact your Super Admin to upgrade your plan.';

            if ($request->expectsJson()) {
                return response()->json([
                    'message' => $message,
                    'module_locked' => true,
                ], 403);
            }

            abort(403, $message);
        }

        // Main Admin and Branch Admin need only subscription access.
        if ($user->role !== 'branch_user') {
            return $next($request);
        }

        // Notifications need subscription access,
        // but no separate branch_user module permission.
        if (
            $routeName &&
            str_starts_with($routeName, 'notifications.')
        ) {
            return $next($request);
        }

        // Branch User needs individual permission also.
        if (!$this->hasIndividualPermission($user, $permissionModule)) {
            abort(
                403,
                'You do not have permission to access this module.'
            );
        }

        return $next($request);
    }
}
