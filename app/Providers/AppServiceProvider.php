<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Observers\AuditObserver;

use App\Models\POSBill;
use App\Models\SalesReturn;
use App\Models\SalesReturnPayment;
use App\Models\PurchaseInvoice;
use App\Models\Expense;
use App\Models\CustomerLedgerEntry;
use App\Models\CustomerPayment;
use App\Models\SupplierLedger;
use App\Models\SupplierPayment;
use App\Models\Inventory;
use App\Models\StockLedger;
use App\Models\StockAdjustment;
use App\Models\FinancialAccount;
use App\Models\CashbookEntry;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\ProductBatch;
use App\Models\POSPayment;

use App\Models\Shop;
use App\Models\Branch;
use App\Models\User;
use App\Models\ShopSubscription;
use App\Models\SubscriptionUpgradeRequest;

use App\Services\SuperAdminNotificationService;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        /*
        |--------------------------------------------------------------------------
        | Existing Audit Observers
        |--------------------------------------------------------------------------
        */

        $models = [
            POSBill::class,
            POSPayment::class,
            SalesReturn::class,
            SalesReturnPayment::class,
            PurchaseInvoice::class,
            Expense::class,
            CustomerLedgerEntry::class,
            CustomerPayment::class,
            SupplierLedger::class,
            SupplierPayment::class,
            Inventory::class,
            StockLedger::class,
            StockAdjustment::class,
            FinancialAccount::class,
            CashbookEntry::class,
            Product::class,
            ProductVariant::class,
            ProductBatch::class,
        ];

        foreach ($models as $model) {
            $model::observe(AuditObserver::class);
        }

        /*
        |--------------------------------------------------------------------------
        | Super Admin Notifications
        |--------------------------------------------------------------------------
        */

        // Shop Created
        Shop::created(function (Shop $shop) {
            app(SuperAdminNotificationService::class)->notify(
                'New Shop Created',
                $shop->shop_name . ' has been registered.',
                route('superadmin.shops.edit', $shop->id, false),
                'fas fa-store',
                'success',
                'shop_created',
                ['shop_name' => $shop->shop_name],
                $shop->id
            );
        });

        // Branch Created
        Branch::created(function (Branch $branch) {
            app(SuperAdminNotificationService::class)->notify(
                'New Branch Created',
                $branch->branch_name . ' has been created.',
                route('superadmin.branches.index', [], false),
                'fas fa-code-branch',
                'info',
                'branch_created',
                [
                    'branch_name' => $branch->branch_name,
                    'shop_id' => $branch->shop_id,
                ],
                $branch->shop_id,
                $branch->id
            );
        });

        // User Created
        User::created(function (User $user) {
            if ($user->role === 'super_admin') {
                return;
            }

            app(SuperAdminNotificationService::class)->notify(
                'New User Created',
                $user->name . ' has been added to the system.',
                route('superadmin.users.index', [], false),
                'fas fa-user-plus',
                'info',
                'user_created',
                [
                    'user_name' => $user->name,
                    'role' => $user->role,
                ],
                $user->shop_id,
                $user->branch_id
            );
        });

        // Subscription Created
        ShopSubscription::created(function (ShopSubscription $subscription) {
            app(SuperAdminNotificationService::class)->notify(
                'New Subscription Created',
                'A subscription has been created for Shop #' . $subscription->shop_id . '.',
                route(
                    'superadmin.shops.subscription',
                    $subscription->shop_id,
                    false
                ),
                'fas fa-id-card',
                'success',
                'subscription_created',
                [
                    'subscription_id' => $subscription->id,
                    'status' => $subscription->status,
                    'expires_at' => $subscription->expires_at?->toDateString(),
                ],
                $subscription->shop_id
            );
        });

        // Subscription Upgrade Request Submitted
        SubscriptionUpgradeRequest::created(function (
            SubscriptionUpgradeRequest $upgradeRequest
        ) {
            app(SuperAdminNotificationService::class)->notify(
                'Subscription Upgrade Request',
                'A shop has submitted a subscription upgrade request.',
                route(
                    'superadmin.subscription-upgrade-requests.show',
                    $upgradeRequest->id,
                    false
                ),
                'fas fa-arrow-up',
                'warning',
                'subscription_upgrade_submitted',
                [
                    'upgrade_request_id' => $upgradeRequest->id,
                    'shop_id' => $upgradeRequest->shop_id,
                    'status' => $upgradeRequest->status,
                ],
                $upgradeRequest->shop_id
            );
        });
    }
}
