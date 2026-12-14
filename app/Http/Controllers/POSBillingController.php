<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\POSBill;
use App\Models\POSBillItem;
use App\Models\POSPayment;
use App\Models\Inventory;
use App\Models\StockLedger;
use App\Models\Customer;
use App\Models\Shop;
use App\Models\ShopSetting;
use App\Models\Contractor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\ValidationException;
use Carbon\Carbon;
use App\Models\CustomerPayment;
use App\Models\CustomerLedgerEntry;
use Illuminate\Support\Str;

class POSBillingController extends Controller
{
    public function index()
{
    $contractors = Contractor::where('is_active', true)
        ->orderBy('name')
        ->get([
            'id',
            'name',
            'contractor_code',
            'phone',
        ]);

    return view('admin.pos-billing.index', compact('contractors'));
}

    /*
    |--------------------------------------------------------------------------
    | PRODUCT SEARCH
    |--------------------------------------------------------------------------
    */

    public function searchProducts(Request $request)
    {
        $search = trim($request->get('q', ''));

        if (strlen($search) < 2) {
            return response()->json(['products' => []]);
        }

        $products = Product::query()
            ->where(function ($query) use ($search) {

                $query->where(function ($q) use ($search) {
                    $q->where('product_name', 'LIKE', "%{$search}%")
                        ->orWhere('sku', 'LIKE', "%{$search}%")
                        ->orWhere('brand', 'LIKE', "%{$search}%")
                        ->orWhere('category', 'LIKE', "%{$search}%")
                        ->orWhere('barcode', 'LIKE', "%{$search}%")
                        ->orWhere('hsn_code', 'LIKE', "%{$search}%");
                });

                $query->orWhereHas('variants', function ($variantQuery) use ($search) {
                    $variantQuery->where('status', 1)
                        ->where(function ($q) use ($search) {
                            $q->where('variant_name', 'LIKE', "%{$search}%")
                                ->orWhere('shade', 'LIKE', "%{$search}%")
                                ->orWhere('sku', 'LIKE', "%{$search}%")
                                ->orWhere('barcode', 'LIKE', "%{$search}%");
                        });
                });
            })
            ->with(['variants' => function ($query) {
                $query->where('status', 1);
            }])
            ->limit(15)
            ->get();

        return response()->json([
            'products' => $products
        ]);
    }

public function searchCustomers(Request $request)
{
    $search = trim($request->get('q', ''));

    if (strlen($search) < 2) {
        return response()->json([
            'customers' => []
        ]);
    }

    $customers = Customer::query()
        ->where(function ($query) use ($search) {
            $query->where('name', 'LIKE', "%{$search}%")
                ->orWhere('phone', 'LIKE', "%{$search}%")
                ->orWhere('customer_code', 'LIKE', "%{$search}%");
        })
        ->limit(10)
        ->get()
        ->map(function ($customer) {
            return [
                'id' => $customer->id,
                'name' => $customer->name,
                'phone' => $customer->phone,
                'customer_code' => $customer->customer_code,
                'outstanding' => $customer->outstanding,
                'credit_limit' => $customer->credit_limit,
            ];
        });

    return response()->json([
        'customers' => $customers
    ]);
}

    /*
    |--------------------------------------------------------------------------
    | HOLD BILL
    |--------------------------------------------------------------------------
    */

    public function holdBill(Request $request)
    {
        $data = $request->validate([
            'bill_id' => 'nullable|integer',
            'billing_type' => 'required|in:gst,non_gst',
            'customer_id' => 'nullable|integer',
            'contractor_id' => 'nullable|integer',
            'notes' => 'nullable|string|max:1000',
            'bill_discount_type' => 'nullable|in:fixed,percentage',
            'bill_discount_value' => 'nullable|numeric|min:0',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|integer',
            'items.*.variant_id' => 'nullable|integer',
            'items.*.quantity' => 'required|numeric|min:0.001',
            'items.*.discount_type' => 'nullable|in:fixed,percentage',
            'items.*.discount_value' => 'nullable|numeric|min:0',
        ]);

        return DB::transaction(function () use ($data) {

            $bill = null;
            $contractor = null;

if (!empty($data['contractor_id'])) {
    $contractor = Contractor::where('is_active', true)
        ->find($data['contractor_id']);

    if (!$contractor) {
        throw ValidationException::withMessages([
            'contractor_id' => 'Selected contractor is invalid or inactive.',
        ]);
    }
}

            if (!empty($data['bill_id'])) {
                $bill = POSBill::where('status', 'held')
                    ->lockForUpdate()
                    ->findOrFail($data['bill_id']);
            }

            if (!$bill) {
                $bill = new POSBill();
                $bill->created_by = Auth::id();
            }

            $bill->customer_id = $data['customer_id'] ?? null;
            $bill->contractor_id = $contractor?->id;
            $bill->billing_type = $data['billing_type'];
            $bill->status = 'held';
            $bill->bill_date = now();
            $bill->notes = $data['notes'] ?? null;
            $bill->bill_discount_type = $data['bill_discount_type'] ?? null;
            $bill->bill_discount_value = $data['bill_discount_value'] ?? 0;
            $bill->held_at = now();

            $this->assignInvoiceNumber($bill);

            $bill->save();

            $bill->items()->delete();

            $calculation = $this->calculateBill($data['items'], $bill);

            $this->saveBillItems($bill, $calculation['items']);

            $this->saveBillTotals($bill, $calculation);

            return response()->json([
                'success' => true,
                'message' => 'Bill held successfully.',
                'bill_id' => $bill->id,
                'invoice_number' => $bill->invoice_number,
                'totals' => $calculation['totals']
            ]);
        });
    }

    /*
    |--------------------------------------------------------------------------
    | HELD BILLS
    |--------------------------------------------------------------------------
    */

    public function heldBills()
    {
        $bills = POSBill::with(['customer', 'items','contractor'])
            ->where('status', 'held')
            ->latest()
            ->get();

        return response()->json([
            'success' => true,
            'bills' => $bills,
            'contractor_id' => $bill->contractor_id,
            'contractor_name' => $bill->contractor?->name,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | RESUME BILL
    |--------------------------------------------------------------------------
    */

    public function resumeBill($id)
    {
        $bill = POSBill::with(['items', 'customer','contractor'])
            ->where('status', 'held')
            ->findOrFail($id);

        return response()->json([
            'success' => true,
            'bill' => $bill
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | COMPLETE BILL
    |--------------------------------------------------------------------------
    */


public function completeBill(Request $request)
{
    $data = $request->validate([
        'bill_id' => 'nullable|integer',
        'billing_type' => 'required|in:gst,non_gst',
        'customer_id' => 'nullable|integer',
        'contractor_id' => 'nullable|integer',
        'notes' => 'nullable|string|max:1000',

        'bill_discount_type' => 'nullable|in:fixed,percentage',
        'bill_discount_value' => 'nullable|numeric|min:0',

        'items' => 'required|array|min:1',
        'items.*.product_id' => 'required|integer',
        'items.*.variant_id' => 'nullable|integer',
        'items.*.quantity' => 'required|numeric|min:0.001',
        'items.*.discount_type' => 'nullable|in:fixed,percentage',
        'items.*.discount_value' => 'nullable|numeric|min:0',

        // Empty payments array is allowed for a fully credit sale.
        'payments' => 'nullable|array',
        'payments.*.method' => 'required|in:cash,upi,card,bank_transfer',
        'payments.*.amount' => 'required|numeric|min:0.01',
        'payments.*.reference' => 'nullable|string|max:255',
    ]);

    return DB::transaction(function () use ($data) {

        $bill = null;
        $contractor = null;

if (!empty($data['contractor_id'])) {
    $contractor = Contractor::where('is_active', true)
        ->find($data['contractor_id']);

    if (!$contractor) {
        throw ValidationException::withMessages([
            'contractor_id' => 'Selected contractor is invalid or inactive.',
        ]);
    }
}

        if (!empty($data['bill_id'])) {
            $bill = POSBill::where('status', 'held')
                ->lockForUpdate()
                ->findOrFail($data['bill_id']);
        }

        if (!$bill) {
            $bill = new POSBill();
            $bill->created_by = Auth::id();
        }

        $customer = null;

        if (!empty($data['customer_id'])) {
            $customer = Customer::lockForUpdate()
                ->findOrFail($data['customer_id']);
        }

        $bill->customer_id = $customer?->id;
        $bill->contractor_id = $contractor?->id;
        $bill->billing_type = $data['billing_type'];
        $bill->bill_date = now();
        $bill->notes = $data['notes'] ?? null;
        $bill->bill_discount_type = $data['bill_discount_type'] ?? null;
        $bill->bill_discount_value = $data['bill_discount_value'] ?? 0;

        $this->assignInvoiceNumber($bill);

        $calculation = $this->calculateBill($data['items'], $bill);

        $grandTotal = round(
            (float) $calculation['totals']['grand_total'],
            2
        );

        $payments = $data['payments'] ?? [];

        $paidAmount = round(
            collect($payments)->sum(function ($payment) {
                return (float) $payment['amount'];
            }),
            2
        );

        if ($paidAmount - $grandTotal > 0.01) {
            throw ValidationException::withMessages([
                'payments' => 'Payment cannot exceed the bill total.'
            ]);
        }

        $balanceDue = round($grandTotal - $paidAmount, 2);

        if ($balanceDue > 0.01 && !$customer) {
            throw ValidationException::withMessages([
                'customer_id' => 'Select a customer for credit or partial payment.'
            ]);
        }

        /*
         * Credit limit validation.
         *
         * Existing outstanding + new unpaid amount
         * must not exceed the customer's credit limit.
         */

        if ($customer && $balanceDue > 0.01) {

            $existingOutstanding = (float) $customer->outstanding;
            $creditLimit = (float) $customer->credit_limit;

            $projectedOutstanding = round(
                $existingOutstanding + $balanceDue,
                2
            );

            if ($projectedOutstanding > $creditLimit + 0.01) {

                $availableCredit = max(
                    0,
                    $creditLimit - $existingOutstanding
                );

                throw ValidationException::withMessages([
                    'customer_id' => 'Credit limit exceeded. Available credit: ₹'
                        . number_format($availableCredit, 2)
                ]);
            }
        }

        /*
         * Save bill first so it has an ID.
         * Everything remains inside the transaction.
         */

        $bill->status = 'completed';
        $bill->completed_by = Auth::id();
        $bill->completed_at = now();
        $bill->held_at = null;
        $bill->paid_amount = $paidAmount;
        $bill->balance_due = $balanceDue;

        $bill->save();

        /*
         * Deduct stock.
         * Any error rolls back the bill and all payment entries.
         */

        $this->deductStock($calculation['items'], $bill);

        $bill->items()->delete();

        $this->saveBillItems($bill, $calculation['items']);

        $this->saveBillTotals($bill, $calculation);

        /*
         * Create invoice debit in customer ledger.
         */

        $runningBalance = 0;

        if ($customer) {

            $runningBalance = (float) $customer->outstanding;

            $runningBalance = round(
                $runningBalance + $grandTotal,
                2
            );

            if ($grandTotal > 0) {

                CustomerLedgerEntry::create([
                    'customer_id' => $customer->id,
                    'entry_type' => 'invoice',
                    'reference_type' => POSBill::class,
                    'reference_id' => $bill->id,
                    'entry_number' => $this->generateLedgerEntryNumber(),
                    'entry_date' => now()->toDateString(),
                    'description' => 'POS Invoice ' . $bill->invoice_number,
                    'debit' => $grandTotal,
                    'credit' => 0,
                    'balance' => $runningBalance,
                ]);
            }
        }

        /*
         * Save each received payment.
         */

        foreach ($payments as $payment) {

            $method = $payment['method'];
            $amount = round((float) $payment['amount'], 2);

            // POS uses bank_transfer; CustomerPayment uses bank.
            $customerPaymentMethod = $method === 'bank_transfer'
                ? 'bank'
                : $method;

            POSPayment::create([
                'pos_bill_id' => $bill->id,
                'payment_method' => $method,
                'amount' => $amount,
                'transaction_reference' => $payment['reference'] ?? null,
                'notes' => 'POS Invoice ' . $bill->invoice_number,
                'paid_at' => now(),
                'received_by' => Auth::id(),
            ]);

            /*
             * Customer receipt and ledger credit.
             */

            if ($customer) {

                $receiptNumber = $this->generateCustomerReceiptNumber();

                $customerReceipt = CustomerPayment::create([
                    'customer_id' => $customer->id,
                    'receipt_number' => $receiptNumber,
                    'payment_date' => now()->toDateString(),
                    'payment_method' => $customerPaymentMethod,
                    'amount' => $amount,
                    'transaction_reference' => $payment['reference'] ?? null,
                    'notes' => 'Payment against POS Invoice '
                        . $bill->invoice_number,
                    'status' => 'posted',
                ]);

                $runningBalance = round(
                    $runningBalance - $amount,
                    2
                );

                CustomerLedgerEntry::create([
                    'customer_id' => $customer->id,
                    'entry_type' => 'payment',
                    'reference_type' => CustomerPayment::class,
                    'reference_id' => $customerReceipt->id,
                    'entry_number' => $this->generateLedgerEntryNumber(),
                    'entry_date' => now()->toDateString(),
                    'description' => 'Payment received - '
                        . $receiptNumber
                        . ' against Invoice '
                        . $bill->invoice_number,
                    'debit' => 0,
                    'credit' => $amount,
                    'balance' => $runningBalance,
                ]);
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'Bill completed successfully.',
            'bill_id' => $bill->id,
            'invoice_number' => $bill->invoice_number,
            'grand_total' => $grandTotal,
            'paid_amount' => $paidAmount,
            'balance_due' => $balanceDue,
            'payment_status' => $balanceDue <= 0.01
                ? 'paid'
                : ($paidAmount > 0 ? 'partial' : 'credit'),
        ]);
    });
}

/*
|--------------------------------------------------------------------------
| CUSTOMER LEDGER ENTRY NUMBER
|--------------------------------------------------------------------------
*/

private function generateLedgerEntryNumber(): string
{
    do {
        $number = 'LED-' . now()->format('YmdHis')
            . '-' . strtoupper(Str::random(6));
    } while (
        CustomerLedgerEntry::withoutGlobalScopes()
            ->where('entry_number', $number)
            ->exists()
    );

    return $number;
}

/*
|--------------------------------------------------------------------------
| CUSTOMER PAYMENT RECEIPT NUMBER
|--------------------------------------------------------------------------
*/

private function generateCustomerReceiptNumber(): string
{
    do {
        $number = 'RCP-' . now()->format('YmdHis')
            . '-' . strtoupper(Str::random(6));
    } while (
        CustomerPayment::withoutGlobalScopes()
            ->where('receipt_number', $number)
            ->exists()
    );

    return $number;
}

    /*
    |--------------------------------------------------------------------------
    | BILL CALCULATION
    |--------------------------------------------------------------------------
    */

    private function calculateBill(array $requestedItems, POSBill $bill): array
    {
        $shopId = Auth::user()->shop_id ?? session('shop_id');

        $shop = Shop::find($shopId);

        if (!$shop) {
            throw ValidationException::withMessages([
                'shop' => 'Shop information not found.'
            ]);
        }

$settings = ShopSetting::first();

$gstEnabled = ($settings?->gst_enabled ?? true)
    && ($bill->billing_type ?? 'gst') === 'gst';
        $customer = $bill->customer_id
            ? Customer::find($bill->customer_id)
            : null;

        $isInterState = $customer
            && strtolower(trim((string) $customer->state))
                !== strtolower(trim((string) $shop->state));

        $items = [];
        $subtotal = 0;
        $lineDiscountTotal = 0;
        $totalTaxable = 0;

        foreach ($requestedItems as $requested) {

            $product = Product::findOrFail($requested['product_id']);

            $variant = null;

            if (!empty($requested['variant_id'])) {
                $variant = ProductVariant::where(
                    'product_id',
                    $product->id
                )->findOrFail($requested['variant_id']);
            }

            $quantity = round((float) $requested['quantity'], 3);

            $price = (float) (
                $variant?->selling_price ?? $product->selling_price
            );

            $mrp = (float) (
                $variant?->mrp ?? $product->mrp
            );

            $gstRate = $gstEnabled
                ? (float) $product->gst_rate
                : 0;

            $gross = round($price * $quantity, 2);

            $discountType = $requested['discount_type'] ?? null;
            $discountValue = (float) ($requested['discount_value'] ?? 0);

            $discount = 0;

            if ($discountType === 'percentage') {
                if ($discountValue > 100) {
                    throw ValidationException::withMessages([
                        'items' => 'Line discount cannot exceed 100%.'
                    ]);
                }

                $discount = $gross * $discountValue / 100;
            } elseif ($discountType === 'fixed') {
                $discount = $discountValue;
            }

            $discount = round(min($discount, $gross), 2);

            $taxable = round($gross - $discount, 2);

            $subtotal += $gross;
            $lineDiscountTotal += $discount;
            $totalTaxable += $taxable;

            $items[] = [
                'product' => $product,
                'variant' => $variant,
                'quantity' => $quantity,
                'price' => $price,
                'mrp' => $mrp,
                'gross' => $gross,
                'discount_type' => $discountType,
                'discount_value' => $discountValue,
                'discount' => $discount,
                'taxable' => $taxable,
                'gst_rate' => $gstRate,
                'cgst' => 0,
                'sgst' => 0,
                'igst' => 0,
                'total' => 0,
            ];
        }

        /*
         * Bill-level discount.
         */

        $billDiscountType = $bill->bill_discount_type;
        $billDiscountValue = (float) $bill->bill_discount_value;

        $billDiscount = 0;

        if ($billDiscountType === 'percentage') {
            if ($billDiscountValue > 100) {
                throw ValidationException::withMessages([
                    'bill_discount_value' => 'Bill discount cannot exceed 100%.'
                ]);
            }

            $billDiscount = $totalTaxable * $billDiscountValue / 100;
        } elseif ($billDiscountType === 'fixed') {
            $billDiscount = $billDiscountValue;
        }

        $billDiscount = round(
            min($billDiscount, $totalTaxable),
            2
        );

        /*
         * Distribute bill discount proportionally to items.
         */

        $allocatedDiscount = 0;
        $lastIndex = count($items) - 1;

        foreach ($items as $index => &$item) {

            if ($totalTaxable > 0) {
                if ($index === $lastIndex) {
                    $allocation = round(
                        $billDiscount - $allocatedDiscount,
                        2
                    );
                } else {
                    $allocation = round(
                        $billDiscount * ($item['taxable'] / $totalTaxable),
                        2
                    );
                }
            } else {
                $allocation = 0;
            }

            $allocatedDiscount += $allocation;

            $item['taxable'] = round(
                $item['taxable'] - $allocation,
                2
            );

            $tax = round(
                $item['taxable'] * $item['gst_rate'] / 100,
                2
            );

            if ($isInterState) {
                $item['igst'] = $tax;
            } else {
                $item['cgst'] = round($tax / 2, 2);
                $item['sgst'] = round($tax - $item['cgst'], 2);
            }

            $item['total'] = round(
                $item['taxable']
                + $item['cgst']
                + $item['sgst']
                + $item['igst'],
                2
            );
        }

        unset($item);

        $taxableTotal = round(
            array_sum(array_column($items, 'taxable')),
            2
        );

        $cgst = round(array_sum(array_column($items, 'cgst')), 2);
        $sgst = round(array_sum(array_column($items, 'sgst')), 2);
        $igst = round(array_sum(array_column($items, 'igst')), 2);

        $taxTotal = round($cgst + $sgst + $igst, 2);

        $grandTotal = round($taxableTotal + $taxTotal, 2);

        return [
            'items' => $items,

            'totals' => [
                'subtotal' => round($subtotal, 2),
                'line_discount_total' => round($lineDiscountTotal, 2),
                'bill_discount_amount' => $billDiscount,
                'taxable_amount' => $taxableTotal,
                'cgst_amount' => $cgst,
                'sgst_amount' => $sgst,
                'igst_amount' => $igst,
                'tax_total' => $taxTotal,
                'grand_total' => $grandTotal,
            ]
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | SAVE BILL ITEMS
    |--------------------------------------------------------------------------
    */

    private function saveBillItems(POSBill $bill, array $items): void
    {
        foreach ($items as $item) {

            $product = $item['product'];
            $variant = $item['variant'];

            $bill->items()->create([
                'product_id' => $product->id,
                'product_variant_id' => $variant?->id,

                'product_name' => $product->product_name,
                'variant_name' => $variant?->variant_name,
                'sku' => $variant?->sku ?? $product->sku,
                'barcode' => $variant?->barcode ?? $product->barcode,
                'hsn_code' => $product->hsn_code,
                'unit' => $product->unit,

                'quantity' => $item['quantity'],
                'mrp' => $item['mrp'],
                'unit_price' => $item['price'],
                'gross_amount' => $item['gross'],

                'discount_type' => $item['discount_type'],
                'discount_value' => $item['discount_value'],
                'discount_amount' => $item['discount'],

                'taxable_amount' => $item['taxable'],
                'gst_rate' => $item['gst_rate'],

                'cgst_amount' => $item['cgst'],
                'sgst_amount' => $item['sgst'],
                'igst_amount' => $item['igst'],

                'total_amount' => $item['total'],
            ]);
        }
    }

    /*
    |--------------------------------------------------------------------------
    | SAVE BILL TOTALS
    |--------------------------------------------------------------------------
    */

    private function saveBillTotals(POSBill $bill, array $calculation): void
    {
        $totals = $calculation['totals'];

        $bill->subtotal = $totals['subtotal'];
        $bill->line_discount_total = $totals['line_discount_total'];

        $bill->bill_discount_amount = $totals['bill_discount_amount'];

        $bill->taxable_amount = $totals['taxable_amount'];

        $bill->cgst_amount = $totals['cgst_amount'];
        $bill->sgst_amount = $totals['sgst_amount'];
        $bill->igst_amount = $totals['igst_amount'];

        $bill->tax_total = $totals['tax_total'];
        $bill->grand_total = $totals['grand_total'];

        $bill->save();
    }

    /*
    |--------------------------------------------------------------------------
    | STOCK DEDUCTION
    |--------------------------------------------------------------------------
    */

    private function deductStock(array $items, POSBill $bill): void
    {
        foreach ($items as $item) {

            $query = Inventory::where(
                'product_id',
                $item['product']->id
            );

            if ($item['variant']) {
                $query->where(
                    'product_variant_id',
                    $item['variant']->id
                );
            } else {
                $query->whereNull('product_variant_id');
            }

            $query->whereNull('product_batch_id');

            $inventory = $query->lockForUpdate()->first();

            if (!$inventory) {
                throw ValidationException::withMessages([
                    'stock' => 'Inventory record missing for '
                        . $item['product']->product_name
                ]);
            }

            $before = (float) $inventory->quantity;
            $available = $before - (float) $inventory->reserved_quantity;
            $quantity = (float) $item['quantity'];

            if ($available < $quantity) {
                throw ValidationException::withMessages([
                    'stock' => 'Insufficient stock for '
                        . $item['product']->product_name
                ]);
            }

            $after = round($before - $quantity, 3);

            $inventory->quantity = $after;
            $inventory->save();

            StockLedger::create([
                'inventory_id' => $inventory->id,
                'transaction_type' => 'sale',
                'reference_type' => POSBill::class,
                'reference_id' => $bill->id,
                'reference_number' => $bill->invoice_number,
                'quantity_in' => 0,
                'quantity_out' => $quantity,
                'before_quantity' => $before,
                'after_quantity' => $after,
                'unit_cost' => $inventory->average_cost,
                'total_cost' => round(
                    $quantity * (float) $inventory->average_cost,
                    2
                ),
                'notes' => 'POS Bill Sale',
                'created_by' => Auth::id(),
            ]);
        }
    }

    /*
    |--------------------------------------------------------------------------
    | INVOICE NUMBER
    |--------------------------------------------------------------------------
    */

    private function assignInvoiceNumber(POSBill $bill): void
    {
        if ($bill->invoice_number) {
            return;
        }

        $shopId = Auth::user()->shop_id ?? session('shop_id');
        $branchId = Auth::user()->role === 'branch_admin'
            ? Auth::user()->branch_id
            : session('branch_id');

        if (!$shopId || !$branchId) {
            throw ValidationException::withMessages([
                'branch' => 'Please select an active branch.'
            ]);
        }

        $settings = ShopSetting::where('shop_id', $shopId)
            ->where('branch_id', $branchId)
            ->lockForUpdate()
            ->first();

        if (!$settings) {
            throw ValidationException::withMessages([
                'settings' => 'Branch invoice settings not found.'
            ]);
        }

        $now = Carbon::now();

        $year = (int) $now->format('Y');
        $month = (int) $now->format('n');

        $financialYear = $month >= 4
            ? $year . '-' . ($year + 1)
            : ($year - 1) . '-' . $year;

        $sequence = (int) $settings->invoice_sequence + 1;

        $prefix = $settings->invoice_prefix ?: 'INV';

        $invoiceNumber = $prefix . '/'
            . $financialYear . '/'
            . str_pad($sequence, 5, '0', STR_PAD_LEFT);

        $settings->invoice_sequence = $sequence;
        $settings->financial_year = $financialYear;
        $settings->save();

        $bill->invoice_number = $invoiceNumber;
        $bill->financial_year = $financialYear;
    }

/*
|--------------------------------------------------------------------------
| BILLING HISTORY
|--------------------------------------------------------------------------
*/

public function billingHistory(Request $request)
{
    $query = POSBill::with(['customer', 'items', 'payments','contractor'])
        ->where('status', 'completed');

    if ($request->filled('search')) {
        $search = trim($request->search);

        $query->where(function ($q) use ($search) {
            $q->where('invoice_number', 'LIKE', "%{$search}%")
                ->orWhereHas('customer', function ($customerQuery) use ($search) {
                    $customerQuery->where('name', 'LIKE', "%{$search}%")
                        ->orWhere('phone', 'LIKE', "%{$search}%");
                });
        });
    }

    if ($request->filled('from_date')) {
        $query->whereDate('bill_date', '>=', $request->from_date);
    }

    if ($request->filled('to_date')) {
        $query->whereDate('bill_date', '<=', $request->to_date);
    }

    $bills = $query
        ->orderByDesc('completed_at')
        ->orderByDesc('id')
        ->paginate(15)
        ->withQueryString();

    return view('admin.pos-billing.history', compact('bills'));
}

/*
|--------------------------------------------------------------------------
| DELETE COMPLETED BILL
|--------------------------------------------------------------------------
*/

public function deleteBill($id)
{
    try {

        DB::transaction(function () use ($id) {

            // Find only completed invoice
            $bill = POSBill::where('status', 'completed')
                ->lockForUpdate()
                ->findOrFail($id);

            $billId = $bill->id;
            $customerId = $bill->customer_id;

            /*
             * 1. Restore inventory using original stock ledger entries.
             */

            $stockEntries = StockLedger::where(
                'reference_type',
                POSBill::class
            )
                ->where('reference_id', $billId)
                ->lockForUpdate()
                ->get();

            foreach ($stockEntries as $entry) {

                $inventory = Inventory::lockForUpdate()
                    ->find($entry->inventory_id);

                if ($inventory) {

                    $inventory->quantity = round(
                        (float) $inventory->quantity
                        + (float) $entry->quantity_out
                        - (float) $entry->quantity_in,
                        3
                    );

                    $inventory->save();
                }
            }

            /*
             * 2. Delete customer ledger entries linked to this invoice.
             */

            CustomerLedgerEntry::where(
                'reference_type',
                POSBill::class
            )
                ->where('reference_id', $billId)
                ->delete();

            /*
             * 3. Find customer receipts created by this invoice.
             */

            $receiptIds = CustomerPayment::where(
                'customer_id',
                $customerId
            )
                ->where('notes', 'LIKE', '%Invoice ' . $bill->invoice_number . '%')
                ->pluck('id');

            /*
             * 4. Delete ledger entries linked to those receipts.
             */

            if ($receiptIds->isNotEmpty()) {

                CustomerLedgerEntry::where(
                    'reference_type',
                    CustomerPayment::class
                )
                    ->whereIn('reference_id', $receiptIds)
                    ->delete();

                CustomerPayment::whereIn('id', $receiptIds)
                    ->delete();
            }

            /*
             * 5. Delete stock ledger entries.
             */

            StockLedger::where(
                'reference_type',
                POSBill::class
            )
                ->where('reference_id', $billId)
                ->delete();

            /*
             * 6. Delete POS payments.
             */

            POSPayment::where('pos_bill_id', $billId)->delete();

            /*
             * 7. Delete invoice items.
             */

            POSBillItem::where('pos_bill_id', $billId)->delete();

            /*
             * 8. Delete invoice.
             */

            $bill->delete();
        });

        return redirect()
            ->route('pos-billing.history')
            ->with('success', 'Invoice deleted successfully and stock restored.');

    } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {

        return redirect()
            ->route('pos-billing.history')
            ->with('error', 'Invoice not found.');

    } catch (\Throwable $e) {

        report($e);

        return redirect()
            ->route('pos-billing.history')
            ->with('error', 'Unable to delete invoice. Please try again.');
    }
}

/*
|--------------------------------------------------------------------------
| VIEW / PRINT INVOICE
|--------------------------------------------------------------------------
*/


/*
|--------------------------------------------------------------------------
| VIEW / PRINT INVOICE
|--------------------------------------------------------------------------
*/

public function showInvoice($id)
{
    $bill = POSBill::with([
        'customer',
        'items',
        'payments',
        'branch',
        'completedBy',
        'contractor'
    ])
        ->where('status', 'completed')
        ->findOrFail($id);

    // Fetch settings for the invoice's own shop and branch.
    $shopSetting = ShopSetting::where('shop_id', $bill->shop_id)
        ->where('branch_id', $bill->branch_id)
        ->first();

    // Show logo only when enabled in General Settings.
    $invoiceLogoUrl = null;

    if (
        $shopSetting &&
        $shopSetting->show_logo_on_invoice &&
        !empty($shopSetting->logo_url)
    ) {
        $logoPath = $shopSetting->logo_url;

        if (filter_var($logoPath, FILTER_VALIDATE_URL)) {
            // External URL, such as a Cloudinary image.
            $invoiceLogoUrl = $logoPath;
        } else {
            // Local public storage image.
            $logoPath = ltrim($logoPath, '/');

            $invoiceLogoUrl = asset(
                str_starts_with($logoPath, 'storage/')
                    ? $logoPath
                    : 'storage/' . $logoPath
            );
        }
    }

    return view(
        'admin.pos-billing.invoice',
        compact('bill', 'shopSetting', 'invoiceLogoUrl')
    );
}

/*
|--------------------------------------------------------------------------
| PRINT LAST COMPLETED INVOICE
|--------------------------------------------------------------------------
*/

public function printLastInvoice()
{
    $bill = POSBill::where('status', 'completed')
        ->orderByDesc('completed_at')
        ->orderByDesc('id')
        ->first();

    if (!$bill) {
        return redirect()
            ->route('pos-billing.history')
            ->with('error', 'No completed invoice found for this branch.');
    }

    return redirect()->route('pos-billing.invoice', $bill->id);
}

}
