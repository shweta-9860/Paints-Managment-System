
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BrandController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProductVariantController;
use App\Http\Controllers\ProductBatchController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\ProductImportExportController;
use App\Http\Controllers\CustomerLedgerController;
use App\Http\Controllers\CustomerPaymentController;
use App\Http\Controllers\CustomerProductPriceController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\StockAdjustmentController;
use App\Http\Controllers\StockCountController;
use App\Http\Controllers\LowStockController;
use App\Http\Controllers\StockValuationController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\SupplierPaymentController;
use App\Http\Controllers\SupplierOutstandingController;
use App\Http\Controllers\SupplierPaymentAllocationController;
use App\Http\Controllers\PaintFinishController;
use App\Http\Controllers\ColourShadeController;
use App\Http\Controllers\ColourMixingFormulaController;
use App\Http\Controllers\BarcodeController;
use App\Http\Controllers\BarcodeManagementController;
use App\Http\Controllers\BranchController;
use App\Http\Controllers\BranchUserController;
use App\Http\Controllers\BranchSwitchController;
use App\Http\Controllers\PaintCalculatorController;
use App\Http\Controllers\POSBillingController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\SalesReturnController;
use App\Http\Controllers\TwoFactorController;
use App\Http\Controllers\ContractorController;
use App\Http\Controllers\GeneralSettingController;
use App\Http\Controllers\admin\BackupRestoreController;
use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\PurchaseReturnController;
use App\Http\Controllers\QuotationController;
use App\Http\Controllers\SuperAdmin\Auth\SuperAdminLoginController;
use App\Http\Controllers\SuperAdmin\Auth\SuperAdminTwoFactorController;
use App\Http\Controllers\SuperAdmin\SuperAdminDashboardController;
use App\Http\Controllers\SuperAdmin\BranchManagementController;
use App\Http\Controllers\SuperAdmin\SubscriptionPlanController;
use App\Http\Controllers\SuperAdmin\ShopSubscriptionController;
use App\Http\Controllers\SubscriptionUpgradeRequestController;
use App\Http\Controllers\SuperAdmin\SuperAdminSettingsController;
use App\Http\Controllers\SuperAdmin\SubscriptionUpgradeRequestController as SuperAdminSubscriptionUpgradeRequestController;
// ==========================================
// AUTHENTICATION
// ==========================================

Route::get('/login', [LoginController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [LoginController::class, 'login'])
    ->name('login.submit');

Route::post('/logout', [LoginController::class, 'logout'])
    ->name('logout');
// Two-Factor Authentication Login Challenge
Route::get('/two-factor-challenge', [TwoFactorController::class, 'showChallenge'])
    ->name('two-factor.challenge');

Route::post('/two-factor-challenge', [TwoFactorController::class, 'verifyChallenge'])
    ->middleware('throttle:5,1')
    ->name('two-factor.verify');// ==========================================
// CHANGE PASSWORD
// ==========================================

Route::middleware(['auth'])->group(function () {

    Route::get('/change-password', [PasswordController::class, 'edit'])
        ->name('password.change');

    Route::post('/change-password', [PasswordController::class, 'update'])
        ->middleware('throttle:5,1')
        ->name('password.update');

});
// ==========================================
// SHOP SUBSCRIPTION UPGRADE REQUESTS
// ==========================================

Route::middleware(['auth'])
    ->prefix('subscription-upgrades')
    ->name('subscription-upgrades.')
    ->controller(SubscriptionUpgradeRequestController::class)
    ->group(function () {

        Route::get('/', 'index')
            ->name('index');

        Route::get('/create', 'create')
            ->name('create');

        Route::post('/', 'store')
            ->name('store');
    });
// ==========================================
// SETTINGS DASHBOARD
// ==========================================

Route::middleware(['auth'])->group(function () {

    Route::get('/settings', function () {
        return view('settings.index');
    })->name('settings.index');

});

// ==========================================
// TWO-FACTOR AUTHENTICATION SETTINGS
// ==========================================

Route::middleware('auth')
    ->prefix('settings/two-factor')
    ->name('two-factor.')
    ->controller(TwoFactorController::class)
    ->group(function () {

        // 2FA Settings Page
        Route::get('/', 'index')
            ->name('settings');

        // Generate QR Code and Secret
        Route::post('/setup', 'enableSetup')
            ->name('setup')
            ->middleware('throttle:5,1');

        // Verify OTP and Enable 2FA
        Route::post('/confirm', 'confirmSetup')
            ->name('confirm')
            ->middleware('throttle:5,1');

        // Disable 2FA
        Route::post('/disable', 'disable')
            ->name('disable')
            ->middleware('throttle:5,1');

        // Regenerate Recovery Codes
        Route::post('/recovery-codes/regenerate', 'regenerateRecoveryCodes')
            ->name('recovery-codes')
            ->middleware('throttle:5,1');
    });
// ==========================================
// DASHBOARD
// ==========================================

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware('auth')
    ->name('dashboard');

// ==========================================
// BRANDS
// ==========================================

Route::resource('brands', BrandController::class)
    ->except(['show']);

Route::patch('/brands/{brand}/status', [BrandController::class, 'toggleStatus'])
    ->name('brands.status');
Route::resource('paint-finishes', PaintFinishController::class)
    ->except(['show'])
    ->parameters(['paint-finishes' => 'paintFinish']);

Route::patch('/paint-finishes/{paintFinish}/status', [PaintFinishController::class, 'toggleStatus'])
    ->name('paint-finishes.status');
    // Colour Shade Management
Route::resource('colour-shades', ColourShadeController::class)
    ->except(['show']);

Route::patch('colour-shades/{colourShade}/status',
    [ColourShadeController::class, 'status'])
    ->name('colour-shades.status');
// ==========================================
// CATEGORIES
// ==========================================

Route::resource('categories', CategoryController::class)
    ->except(['show']);

Route::patch('/categories/{category}/status', [CategoryController::class, 'toggleStatus'])
    ->name('categories.status');


// ==========================================
// PRODUCTS
// ==========================================

Route::resource('products', ProductController::class)
    ->except(['show']);


// ==========================================
// ALL PRODUCT VARIANTS
// ==========================================

Route::get('/product-variants', [ProductVariantController::class, 'allVariants'])
    ->name('products.variants.all');


// ==========================================
// PRODUCT-SPECIFIC VARIANTS
// ==========================================

Route::prefix('products/{product}/variants')
    ->name('products.variants.')
    ->controller(ProductVariantController::class)
    ->group(function () {

        Route::get('/', 'index')->name('index');

        Route::get('/create', 'create')->name('create');

        Route::post('/', 'store')->name('store');

        Route::get('/{variant}/edit', 'edit')->name('edit');

        Route::put('/{variant}', 'update')->name('update');

        Route::delete('/{variant}', 'destroy')->name('destroy');
    });


// ==========================================
// GLOBAL PRODUCT VARIANT
// ==========================================

Route::get('/product-variants/create', [ProductVariantController::class, 'globalCreate'])
    ->name('products.variants.global-create');

Route::post('/product-variants/create', [ProductVariantController::class, 'globalStore'])
    ->name('products.variants.global-store');


// ==========================================
// PRODUCT BATCHES
// ==========================================

Route::prefix('product-batches')
    ->name('product-batches.')
    ->controller(ProductBatchController::class)
    ->group(function () {

        Route::get('/', 'index')->name('index');

        Route::get('/create', 'create')->name('create');

        Route::post('/', 'store')->name('store');

        Route::get('/{batch}/edit', 'edit')->name('edit');

        Route::put('/{batch}', 'update')->name('update');

        Route::delete('/{batch}', 'destroy')->name('destroy');
    });


// ==========================================
// PRODUCT IMPORT / EXPORT
// ==========================================

Route::prefix('products')
    ->name('products.')
    ->group(function () {

        Route::post('/import', [
            ProductImportExportController::class,
            'import'
        ])->name('import');

        Route::get('/export/excel', [
            ProductImportExportController::class,
            'exportExcel'
        ])->name('export.excel');

        Route::get('/export/csv', [
            ProductImportExportController::class,
            'exportCsv'
        ])->name('export.csv');
    });

Route::get('/products/import-export', [
    ProductImportExportController::class,
    'index'
])->name('products.import-export');

Route::get('/products/import-template', [
    ProductImportExportController::class,
    'downloadTemplate'
])->name('products.import-template');


// ==========================================
// CUSTOMERS
// ==========================================

Route::resource('customers', CustomerController::class);

Route::get('/customers/{customer}/ledger', [CustomerLedgerController::class, 'index'])
    ->name('customers.ledger');

Route::get('/customers/{customer}/payments/create', [CustomerPaymentController::class, 'create'])
    ->name('customers.payments.create');

Route::post('/customers/{customer}/payments', [CustomerPaymentController::class, 'store'])
    ->name('customers.payments.store');

Route::get('/customer-payments/{payment}/receipt', [CustomerPaymentController::class, 'receipt'])
    ->name('customers.payments.receipt');


// ==========================================
// CUSTOMER PRODUCT PRICING
// ==========================================

Route::prefix('customers/{customer}/pricing')
    ->name('customers.pricing.')
    ->controller(CustomerProductPriceController::class)
    ->group(function () {

        Route::get('/', 'index')->name('index');

        Route::get('/create', 'create')->name('create');

        Route::post('/', 'store')->name('store');

        Route::get('/{price}/edit', 'edit')->name('edit');

        Route::put('/{price}', 'update')->name('update');

        Route::delete('/{price}', 'destroy')->name('destroy');
    });


// ==========================================
// INVENTORY + STOCK VALUATION
// ==========================================

Route::middleware(['auth'])->group(function () {

    // Inventory
    Route::get('/inventory', [InventoryController::class, 'index'])
        ->name('inventory.index');

    // Opening Stock
    Route::get('/inventory/opening-stock', [InventoryController::class, 'openingCreate'])
        ->name('inventory.opening.create');

    Route::post('/inventory/opening-stock', [InventoryController::class, 'openingStore'])
        ->name('inventory.opening.store');

    // Stock Ledger
    Route::get('/inventory/ledger', [InventoryController::class, 'ledger'])
        ->name('inventory.ledger');

    // Stock Valuation
    Route::get('/stock-valuation', [StockValuationController::class, 'index'])
        ->name('stock-valuation.index');

    // Low Stock Alerts
    Route::get('/low-stock', [LowStockController::class, 'index'])
        ->name('low-stock.index');

});


// ==========================================
// STOCK ADJUSTMENTS
// ==========================================

Route::middleware(['auth'])
    ->prefix('stock-adjustments')
    ->name('stock-adjustments.')
    ->controller(StockAdjustmentController::class)
    ->group(function () {

        Route::get('/', 'index')->name('index');

        Route::get('/create', 'create')->name('create');

        Route::post('/', 'store')->name('store');

        Route::post('/{adjustment}/approve', 'approve')
            ->name('approve');

        Route::post('/{adjustment}/reject', 'reject')
            ->name('reject');
    });


// ==========================================
// SUPPLIERS
// ==========================================

Route::middleware(['auth'])->group(function () {

    Route::resource('suppliers', SupplierController::class)
        ->except(['show']);


Route::resource('colour-mixing-formulas', ColourMixingFormulaController::class)
    ->except(['show']);
});


// ==========================================
// PHYSICAL STOCK VERIFICATION
// ==========================================

Route::middleware(['auth'])
    ->prefix('stock-counts')
    ->name('stock-counts.')
    ->controller(StockCountController::class)
    ->group(function () {

        Route::get('/', 'index')->name('index');

        Route::get('/create', 'create')->name('create');

        Route::post('/', 'store')->name('store');

        Route::get('/{stockCount}', 'show')->name('show');

        Route::post('/{stockCount}/physical', 'updatePhysical')
            ->name('physical.update');

        Route::post('/{stockCount}/approve', 'approve')
            ->name('approve');

        Route::post('/{stockCount}/reject', 'reject')
            ->name('reject');
    });

use App\Http\Controllers\SupplierLedgerController;

Route::middleware(['auth'])->group(function () {

    Route::get('/suppliers/{supplier}/ledger', [
        SupplierLedgerController::class, 'index'
    ])->name('suppliers.ledger');

});

Route::middleware(['auth'])->group(function () {

    Route::get('/supplier-payments',
        [SupplierPaymentController::class, 'index']
    )->name('supplier-payments.index');

    Route::get('/supplier-payments/create',
        [SupplierPaymentController::class, 'create']
    )->name('supplier-payments.create');

    Route::post('/supplier-payments',
        [SupplierPaymentController::class, 'store']
    )->name('supplier-payments.store');
Route::get(
    '/supplier-payments/{payment}/allocate',
    [SupplierPaymentAllocationController::class, 'create']
)->name('supplier-payments.allocate');

Route::post(
    '/supplier-payments/{payment}/allocate',
    [SupplierPaymentAllocationController::class, 'store']
)->name('supplier-payments.allocate.store');
});

Route::get('/supplier-outstanding',
    [SupplierOutstandingController::class, 'index']
)->name('suppliers.outstanding');

use App\Http\Controllers\PurchaseInvoiceController;

Route::get('/purchase-invoices', [PurchaseInvoiceController::class, 'index'])
    ->name('purchase-invoices.index');

Route::get('/purchase-invoices/create', [PurchaseInvoiceController::class, 'create'])
    ->name('purchase-invoices.create');

Route::post('/purchase-invoices', [PurchaseInvoiceController::class, 'store'])
    ->name('purchase-invoices.store');

Route::get('/purchase-invoices/{purchaseInvoice}', [PurchaseInvoiceController::class, 'show'])
    ->name('purchase-invoices.show');
    // ==========================================
// PURCHASE RETURN MANAGEMENT
// ==========================================

Route::middleware(['auth'])
    ->prefix('purchase-returns')
    ->name('purchase-returns.')
    ->controller(PurchaseReturnController::class)
    ->group(function () {

        Route::get('/', 'index')->name('index');

        Route::get('/create', 'create')->name('create');

        Route::post('/', 'store')->name('store');

        Route::get('/{purchaseReturn}', 'show')->name('show');
    });
// ==========================================
// BARCODE MANAGEMENT
// ==========================================

Route::middleware(['auth'])->group(function () {

    Route::get('/barcode-management', [
        BarcodeManagementController::class,
        'index'
    ])->name('barcodes.index');

});
    // ==========================================
// BARCODE PREVIEW
// ==========================================

Route::middleware(['auth'])->group(function () {

    Route::get('/products/{product}/barcode', [
        BarcodeController::class,
        'product'
    ])->name('products.barcode');

    Route::get('/product-variants/{variant}/barcode', [
        BarcodeController::class,
        'variant'
    ])->name('products.variants.barcode');

});
// Branch Management Routes
Route::middleware('auth')->group(function () {

    Route::get('/branches', [BranchController::class, 'index'])
        ->name('branches.index');

    Route::get('/branches/create', [BranchController::class, 'create'])
        ->name('branches.create');

    Route::post('/branches', [BranchController::class, 'store'])
        ->name('branches.store');

    Route::get('/branches/{branch}/edit', [BranchController::class, 'edit'])
        ->name('branches.edit');

    Route::put('/branches/{branch}', [BranchController::class, 'update'])
        ->name('branches.update');

    Route::patch('/branches/{branch}/toggle-status', [BranchController::class, 'toggleStatus'])
        ->name('branches.toggle-status');
        // Branch User Management Routes
Route::middleware('auth')->group(function () {

    Route::get('/branch-users', [BranchUserController::class, 'index'])
        ->name('branch-users.index');
Route::patch('/branch-users/{user}/status', [BranchUserController::class, 'toggleStatus'])
    ->name('branch-users.status');
    
    Route::get('/branch-users/create', [BranchUserController::class, 'create'])
        ->name('branch-users.create');

    Route::post('/branch-users', [BranchUserController::class, 'store'])
        ->name('branch-users.store');

    Route::get('/branch-users/{user}/edit', [BranchUserController::class, 'edit'])
        ->name('branch-users.edit');

    Route::put('/branch-users/{user}', [BranchUserController::class, 'update'])
        ->name('branch-users.update');

});
});
Route::post('/switch-branch', [
    BranchSwitchController::class,
    'switch'
])->middleware('auth')->name('branch.switch');
use App\Http\Controllers\NotificationController;

Route::middleware(['auth'])->group(function () {

    Route::get('/notifications', [NotificationController::class, 'index'])
        ->name('notifications.index');

    Route::post('/notifications/mark-all-read', [NotificationController::class, 'markAllAsRead'])
        ->name('notifications.markAllRead');
Route::get('/notifications/unread-count', [NotificationController::class, 'unreadCount'])
    ->name('notifications.unreadCount');
    Route::get('/notifications/{id}/read', [NotificationController::class, 'read'])
        ->name('notifications.read');
Route::get('/paint-calculator', [PaintCalculatorController::class, 'index'])
    ->name('paint-calculator.index');
});

// ==========================================
// POS BILLING
// ==========================================


Route::middleware(['auth'])
    ->prefix('pos-billing')
    ->name('pos-billing.')
    ->controller(\App\Http\Controllers\POSBillingController::class)
    ->group(function () {

        Route::get('/', 'index')->name('index');

        Route::get('/search-products', 'searchProducts')
            ->name('search-products');

        Route::post('/hold', 'holdBill')->name('hold');

        Route::get('/held-bills', 'heldBills')
            ->name('held-bills');

        Route::get('/resume/{id}', 'resumeBill')
            ->name('resume');

        Route::post('/complete', 'completeBill')
            ->name('complete');
    
    Route::get('/search-customers', 'searchCustomers')
    ->name('search-customers');
           
    
Route::get('/history', 'billingHistory')
    ->name('history');

Route::get('/last-invoice', 'printLastInvoice')
    ->name('last-invoice');

Route::get('/invoice/{id}', 'showInvoice')
    ->name('invoice');
    Route::delete('/delete/{id}', 'deleteBill')
    ->name('delete');
});

// ==========================================
// SALES RETURN MANAGEMENT
// ==========================================

Route::middleware(['auth'])
    ->prefix('sales-returns')
    ->name('sales-returns.')
    ->controller(SalesReturnController::class)
    ->group(function () {

        Route::get('/', 'index')->name('index');

        Route::get('/create', 'create')->name('create');

        Route::get('/search-invoice', 'searchInvoice')
            ->name('search-invoice');

        Route::post('/', 'store')->name('store');

        Route::get('/{salesReturn}', 'show')
            ->name('show');

        Route::get('/{salesReturn}/receipt', 'receipt')
            ->name('receipt');
    });

// ==========================================
// EXPENSE MANAGEMENT
// ==========================================

Route::middleware(['auth'])->group(function () {

    Route::resource('expenses', ExpenseController::class);

});

// Accounting Module Routes
Route::middleware(['auth'])
    ->prefix('accounting')
    ->name('accounting.')
    ->controller(\App\Http\Controllers\AccountingController::class)
    ->group(function () {
        Route::get('/', 'index')->name('dashboard');
    });


Route::middleware(['auth'])
    ->prefix('accounting/accounts')
    ->name('accounting.accounts.')
    ->controller(\App\Http\Controllers\FinancialAccountController::class)
    ->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/create', 'create')->name('create');
        Route::post('/', 'store')->name('store');
        Route::get('/{account}/edit', 'edit')->name('edit');
        Route::put('/{account}', 'update')->name('update');
        Route::delete('/{account}/delete', 'delete')->name('delete');
        Route::delete('/{account}', 'destroy')->name('destroy');
    });


// Cashbook Module Routes
Route::middleware(['auth'])
    ->prefix('accounting/cashbook')
    ->name('accounting.cashbook.')
    ->controller(\App\Http\Controllers\CashbookController::class)
    ->group(function () {
        Route::get('/', 'index')->name('index');
        Route::post('/', 'store')->name('store');
    });
// Reports & Analytics

Route::middleware(['auth'])->prefix('reports')->name('reports.')->group(function () {

    Route::get('/', [\App\Http\Controllers\ReportsController::class, 'index'])
        ->name('index');

    // Sales Report Export
Route::get('/sales/export/pdf',
    [\App\Http\Controllers\ReportsController::class, 'exportSalesPdf']
)->name('sales.pdf');

Route::get('/sales/export/excel',
    [\App\Http\Controllers\ReportsController::class, 'exportSalesExcel']
)->name('sales.excel');

    Route::get('/sales', [\App\Http\Controllers\ReportsController::class, 'sales'])
        ->name('sales');
    
    Route::get('/purchase', [\App\Http\Controllers\ReportsController::class, 'purchase'])
        ->name('purchase');

    Route::get('/stock', [\App\Http\Controllers\ReportsController::class, 'stock'])
        ->name('stock');

    Route::get('/profit', [\App\Http\Controllers\ReportsController::class, 'profit'])
        ->name('profit');

    Route::get('/gst', [\App\Http\Controllers\ReportsController::class, 'gst'])
        ->name('gst');

    Route::get('/customer', [\App\Http\Controllers\ReportsController::class, 'customer'])
        ->name('customer');

    Route::get('/supplier', [\App\Http\Controllers\ReportsController::class, 'supplier'])
        ->name('supplier');

    Route::get('/expense', [\App\Http\Controllers\ReportsController::class, 'expense'])
        ->name('expense');

    Route::get('/payment', [\App\Http\Controllers\ReportsController::class, 'payment'])
        ->name('payment');

    Route::get('/returns', [\App\Http\Controllers\ReportsController::class, 'returns'])
        ->name('returns');
// Purchase Report Export
Route::get('/purchase/export/pdf',
    [\App\Http\Controllers\ReportsController::class, 'exportPurchasePdf']
)->name('purchase.pdf');

Route::get('/purchase/export/excel',
    [\App\Http\Controllers\ReportsController::class, 'exportPurchaseExcel']
)->name('purchase.excel');


// Stock Report Export
Route::get('/stock/export/pdf',
    [\App\Http\Controllers\ReportsController::class, 'exportStockPdf']
)->name('stock.pdf');

Route::get('/stock/export/excel',
    [\App\Http\Controllers\ReportsController::class, 'exportStockExcel']
)->name('stock.excel');


// Profit & Loss Report Export
Route::get('/profit/export/pdf',
    [\App\Http\Controllers\ReportsController::class, 'exportProfitPdf']
)->name('profit.pdf');

Route::get('/profit/export/excel',
    [\App\Http\Controllers\ReportsController::class, 'exportProfitExcel']
)->name('profit.excel');


// GST Report Export
Route::get('/gst/export/pdf',
    [\App\Http\Controllers\ReportsController::class, 'exportGstPdf']
)->name('gst.pdf');

Route::get('/gst/export/excel',
    [\App\Http\Controllers\ReportsController::class, 'exportGstExcel']
)->name('gst.excel');


// Customer Report Export
Route::get('/customer/export/pdf',
    [\App\Http\Controllers\ReportsController::class, 'exportCustomerPdf']
)->name('customer.pdf');

Route::get('/customer/export/excel',
    [\App\Http\Controllers\ReportsController::class, 'exportCustomerExcel']
)->name('customer.excel');


// Supplier Report Export
Route::get('/supplier/export/pdf',
    [\App\Http\Controllers\ReportsController::class, 'exportSupplierPdf']
)->name('supplier.pdf');

Route::get('/supplier/export/excel',
    [\App\Http\Controllers\ReportsController::class, 'exportSupplierExcel']
)->name('supplier.excel');


// Expense Report Export
Route::get('/expense/export/pdf',
    [\App\Http\Controllers\ReportsController::class, 'exportExpensePdf']
)->name('expense.pdf');

Route::get('/expense/export/excel',
    [\App\Http\Controllers\ReportsController::class, 'exportExpenseExcel']
)->name('expense.excel');


// Payment Report Export
Route::get('/payment/export/pdf',
    [\App\Http\Controllers\ReportsController::class, 'exportPaymentPdf']
)->name('payment.pdf');

Route::get('/payment/export/excel',
    [\App\Http\Controllers\ReportsController::class, 'exportPaymentExcel']
)->name('payment.excel');


// Sales Return Report Export
Route::get('/returns/export/pdf',
    [\App\Http\Controllers\ReportsController::class, 'exportReturnsPdf']
)->name('returns.pdf');

Route::get('/returns/export/excel',
    [\App\Http\Controllers\ReportsController::class, 'exportReturnsExcel']
)->name('returns.excel');
});
// ==========================================
// CONTRACTOR MANAGEMENT
// ==========================================

Route::middleware(['auth'])
    ->prefix('contractors')
    ->name('contractors.')
    ->controller(ContractorController::class)
    ->group(function () {

        Route::get('/', 'index')->name('index');

        Route::get('/create', 'create')->name('create');

        Route::post('/', 'store')->name('store');

        Route::get('/{contractor}', 'show')->name('show');

        Route::get('/{contractor}/edit', 'edit')->name('edit');

        Route::put('/{contractor}', 'update')->name('update');

        Route::delete('/{contractor}', 'destroy')->name('destroy');

        Route::patch('/{contractor}/status', 'toggleStatus')
            ->name('status');
    });

// ==========================================
// BACKUP & RESTORE
// ==========================================

Route::middleware(['auth'])
    ->prefix('backups')
    ->name('backups.')
    ->controller(BackupRestoreController::class)
    ->group(function () {

        Route::get('/', 'index')->name('index');

        Route::post('/create', 'store')->name('store');

        Route::get('/download/{filename}', 'download')
            ->name('download');

        Route::delete('/{backup}', 'destroy')
            ->name('destroy');

        Route::post('/restore', 'restore')->name('restore');

    });

            Route::get('/general-settings', [GeneralSettingController::class, 'index'])
    ->name('general-settings.index');

Route::put('/general-settings', [GeneralSettingController::class, 'update'])
    ->name('general-settings.update');
    // ==========================================
// AUDIT LOGS
// ==========================================

Route::middleware(['auth'])->group(function () {

    Route::get('/audit-logs', [AuditLogController::class, 'index'])
        ->name('audit-logs.index');

});
 // ==========================================
// QUOTATION MANAGEMENT
// ==========================================

Route::middleware(['auth'])
    ->prefix('quotations')
    ->name('quotations.')
    ->controller(QuotationController::class)
    ->group(function () {

        Route::get('/', 'index')->name('index');

        Route::get('/create', 'create')->name('create');

        Route::post('/', 'store')->name('store');

        Route::get('/{quotation}/edit', 'edit')->name('edit');

        Route::put('/{quotation}', 'update')->name('update');

        Route::get('/{quotation}', 'show')->name('show');

        Route::delete('/{quotation}', 'destroy')->name('destroy');

        Route::patch('/{quotation}/status', 'updateStatus')
            ->name('status');
            // WhatsApp PDF Download
        Route::get('/{quotation}/whatsapp-pdf', 'whatsappPdf')
            ->whereNumber('quotation')
            ->name('whatsapp-pdf');
    });   



/*
|--------------------------------------------------------------------------
| Super Admin Authentication Routes
|--------------------------------------------------------------------------
*/

Route::prefix('superadmin')->name('superadmin.')->group(function () {

    // Super Admin Login
    Route::get('/login', [
        SuperAdminLoginController::class,
        'showLoginForm'
    ])->name('login');

    Route::post('/login', [
        SuperAdminLoginController::class,
        'login'
    ])->middleware('throttle:5,1')->name('login.submit');

    // Super Admin 2FA Challenge
    Route::get('/two-factor-challenge', [
        SuperAdminLoginController::class,
        'showTwoFactorChallenge'
    ])->name('two-factor.challenge');

    Route::post('/two-factor-challenge', [
        SuperAdminLoginController::class,
        'verifyTwoFactor'
    ])->middleware('throttle:5,1')->name('two-factor.verify');


    /*
    |--------------------------------------------------------------------------
    | Protected Super Admin Routes
    |--------------------------------------------------------------------------
    */

    Route::middleware('superadmin')->group(function () {

        // Dashboard
        Route::get('/dashboard', [
            SuperAdminDashboardController::class,
            'index'
        ])->name('dashboard');


        /*
        |--------------------------------------------------------------------------
        | Super Admin Notifications
        |--------------------------------------------------------------------------
        */

        Route::prefix('notifications')
            ->name('notifications.')
            ->controller(\App\Http\Controllers\SuperAdmin\SuperAdminNotificationController::class)
            ->group(function () {

                Route::get('/', 'index')->name('index');

                Route::get('/poll', 'poll')->name('poll');

                Route::post('/mark-all-read', 'markAllAsRead')
                    ->name('mark-all-read');

                Route::get('/{id}/read', 'read')
                    ->whereUuid('id')
                    ->name('read');
            });


        /*
        |--------------------------------------------------------------------------
        | Shop Management
        |--------------------------------------------------------------------------
        */

        Route::get('/shops', [
            \App\Http\Controllers\SuperAdmin\ShopManagementController::class,
            'index'
        ])->name('shops.index');

        Route::get('/shops/create', [
            \App\Http\Controllers\SuperAdmin\ShopManagementController::class,
            'create'
        ])->name('shops.create');

        Route::post('/shops', [
            \App\Http\Controllers\SuperAdmin\ShopManagementController::class,
            'store'
        ])->name('shops.store');

        Route::get('/shops/{shop}/edit', [
            \App\Http\Controllers\SuperAdmin\ShopManagementController::class,
            'edit'
        ])->name('shops.edit');

        Route::put('/shops/{shop}', [
            \App\Http\Controllers\SuperAdmin\ShopManagementController::class,
            'update'
        ])->name('shops.update');

        Route::patch('/shops/{shop}/status', [
            \App\Http\Controllers\SuperAdmin\ShopManagementController::class,
            'updateStatus'
        ])->name('shops.status');


        // Shop Subscription Assignment
        Route::get('/shops/{shop}/subscription', [
            ShopSubscriptionController::class,
            'edit'
        ])->name('shops.subscription');

        Route::put('/shops/{shop}/subscription', [
            ShopSubscriptionController::class,
            'update'
        ])->name('shops.subscription.update');


        /*
        |--------------------------------------------------------------------------
        | Branch Management
        |--------------------------------------------------------------------------
        */

        Route::get('/branches', [
            BranchManagementController::class,
            'index'
        ])->name('branches.index');

        Route::get('/branches/create', [
            BranchManagementController::class,
            'create'
        ])->name('branches.create');

        Route::post('/branches', [
            BranchManagementController::class,
            'store'
        ])->name('branches.store');

        Route::get('/branches/{branch}/edit', [
            BranchManagementController::class,
            'edit'
        ])->name('branches.edit');

        Route::put('/branches/{branch}', [
            BranchManagementController::class,
            'update'
        ])->name('branches.update');

        Route::patch('/branches/{branch}/status', [
            BranchManagementController::class,
            'updateStatus'
        ])->name('branches.status');


        /*
        |--------------------------------------------------------------------------
        | Super Admin Backup & Restore
        |--------------------------------------------------------------------------
        */

        Route::prefix('backups')
            ->name('backups.')
            ->controller(\App\Http\Controllers\SuperAdmin\BackupRestoreController::class)
            ->group(function () {

                Route::get('/', 'index')->name('index');

                Route::post('/create', 'store')->name('store');

                Route::get('/download/{backup}', 'download')
                    ->name('download');

                Route::delete('/{backup}', 'destroy')
                    ->name('destroy');

                Route::post('/restore', 'restore')->name('restore');
            });


        /*
        |--------------------------------------------------------------------------
        | Super Admin Two-Factor Authentication
        |--------------------------------------------------------------------------
        */

        Route::get('/two-factor-setup', [
            SuperAdminTwoFactorController::class,
            'index'
        ])->name('two-factor.setup');

        Route::post('/two-factor-setup/confirm', [
            SuperAdminTwoFactorController::class,
            'confirm'
        ])->middleware('throttle:5,1')->name('two-factor.setup.confirm');

        Route::post('/two-factor-setup/cancel', [
            SuperAdminTwoFactorController::class,
            'cancel'
        ])->name('two-factor.setup.cancel');


        /*
        |--------------------------------------------------------------------------
        | Super Admin User Management
        |--------------------------------------------------------------------------
        */

        Route::get('/users', [
            \App\Http\Controllers\SuperAdmin\UserManagementController::class,
            'index'
        ])->name('users.index');

        Route::get('/users/create', [
            \App\Http\Controllers\SuperAdmin\UserManagementController::class,
            'create'
        ])->name('users.create');

        Route::post('/users', [
            \App\Http\Controllers\SuperAdmin\UserManagementController::class,
            'store'
        ])->name('users.store');

        Route::get('/users/{user}/edit', [
            \App\Http\Controllers\SuperAdmin\UserManagementController::class,
            'edit'
        ])->name('users.edit');

        Route::put('/users/{user}', [
            \App\Http\Controllers\SuperAdmin\UserManagementController::class,
            'update'
        ])->name('users.update');

        Route::patch('/users/{user}/status', [
            \App\Http\Controllers\SuperAdmin\UserManagementController::class,
            'updateStatus'
        ])->name('users.status');

        Route::get('/users/{user}/permissions', [
            \App\Http\Controllers\SuperAdmin\UserManagementController::class,
            'permissions'
        ])->name('users.permissions');

        Route::put('/users/{user}/permissions', [
            \App\Http\Controllers\SuperAdmin\UserManagementController::class,
            'updatePermissions'
        ])->name('users.permissions.update');


        /*
        |--------------------------------------------------------------------------
        | Subscription Plans Management
        |--------------------------------------------------------------------------
        */

        Route::resource('subscription-plans', SubscriptionPlanController::class)
            ->except(['show']);

        Route::patch(
            '/subscription-plans/{subscriptionPlan}/toggle-status',
            [SubscriptionPlanController::class, 'toggleStatus']
        )->name('subscription-plans.toggle-status');


        /*
        |--------------------------------------------------------------------------
        | Subscription Upgrade Requests
        |--------------------------------------------------------------------------
        */

        Route::prefix('subscription-upgrade-requests')
            ->name('subscription-upgrade-requests.')
            ->controller(SuperAdminSubscriptionUpgradeRequestController::class)
            ->group(function () {

                Route::get('/', 'index')->name('index');

                Route::get('/{upgradeRequest}/payment-proof', 'paymentProof')
                    ->whereNumber('upgradeRequest')
                    ->name('payment-proof');

                Route::get('/{upgradeRequest}', 'show')
                    ->whereNumber('upgradeRequest')
                    ->name('show');

                Route::post('/{upgradeRequest}/under-verification', 'markUnderVerification')
                    ->whereNumber('upgradeRequest')
                    ->name('under-verification');

                Route::post('/{upgradeRequest}/approve', 'approve')
                    ->whereNumber('upgradeRequest')
                    ->name('approve');

                Route::post('/{upgradeRequest}/reject', 'reject')
                    ->whereNumber('upgradeRequest')
                    ->name('reject');
            });


        /*
        |--------------------------------------------------------------------------
        | Super Admin Audit Logs
        |--------------------------------------------------------------------------
        */

        Route::prefix('audit-logs')
            ->name('audit-logs.')
            ->controller(\App\Http\Controllers\SuperAdmin\AuditLogController::class)
            ->group(function () {

                Route::get('/', 'index')->name('index');

                Route::get('/active-sessions', 'activeSessions')
                    ->name('active-sessions');

                Route::post('/active-sessions/{authActivityLog}/logout', 'logoutSession')
                    ->whereNumber('authActivityLog')
                    ->name('sessions.logout');

                Route::post('/active-sessions/{authActivityLog}/logout-all', 'logoutAllSessions')
                    ->whereNumber('authActivityLog')
                    ->name('sessions.logout-all');

                Route::get('/{authActivityLog}', 'show')
                    ->whereNumber('authActivityLog')
                    ->name('show');
            });


        /*
        |--------------------------------------------------------------------------
        | Super Admin System Settings
        |--------------------------------------------------------------------------
        */

        Route::prefix('settings')
            ->name('settings.')
            ->controller(SuperAdminSettingsController::class)
            ->group(function () {

                Route::get('/', 'index')->name('index');

                Route::post('/general', 'updateGeneral')
                    ->name('general.update');

                Route::post('/login-attempts', 'updateLoginAttempts')
                    ->name('login-attempts.update');

                // Password Policy Settings
                Route::post('/password', 'updatePassword')
                    ->name('password.update');

                Route::post('/two-factor', 'updateTwoFactor')
                    ->name('two-factor.update');
            });


        /*
        |--------------------------------------------------------------------------
        | Super Admin Change Password
        |--------------------------------------------------------------------------
        */

        Route::post('/change-password', [
            \App\Http\Controllers\SuperAdmin\SuperAdminPasswordController::class,
            'update'
        ])
            ->middleware('throttle:5,1')
            ->name('change-password.update');


        /*
        |--------------------------------------------------------------------------
        | Super Admin Logout
        |--------------------------------------------------------------------------
        */

        Route::post('/logout', [
            SuperAdminLoginController::class,
            'logout'
        ])->name('logout');

    });

});


/*
|--------------------------------------------------------------------------
| Public Quotation Share
|--------------------------------------------------------------------------
*/

Route::get('/quotation/share/{quotation}', [
    QuotationController::class,
    'publicShow'
])
    ->name('quotations.public')
    ->middleware('signed');
