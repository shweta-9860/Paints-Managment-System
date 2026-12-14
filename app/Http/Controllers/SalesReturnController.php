<?php

namespace App\Http\Controllers;

use App\Models\SalesReturn;
use App\Models\SalesReturnItem;
use App\Models\SalesReturnPayment;
use App\Models\POSBill;
use App\Models\POSBillItem;
use App\Models\Inventory;
use App\Models\StockLedger;
use App\Models\Customer;
use App\Models\CustomerLedgerEntry;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Str;

class SalesReturnController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | SALES RETURN HISTORY
    |--------------------------------------------------------------------------
    */


public function index(Request $request)
{
    $query = SalesReturn::with([
        'bill',
        'customer',
        'creator',
        'items',
        'payments',
    ]);

    // Search by return number, invoice number or customer
    if ($request->filled('search')) {
        $search = $request->search;

        $query->where(function ($q) use ($search) {
            $q->where('return_number', 'like', "%{$search}%")
                ->orWhereHas('bill', function ($billQuery) use ($search) {
                    $billQuery->where('invoice_number', 'like', "%{$search}%");
                })
                ->orWhereHas('customer', function ($customerQuery) use ($search) {
                    $customerQuery->where('name', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%");
                });
        });
    }

    // Filter by date range
    if ($request->filled('from_date')) {
        $query->whereDate('return_date', '>=', $request->from_date);
    }

    if ($request->filled('to_date')) {
        $query->whereDate('return_date', '<=', $request->to_date);
    }

    // Filter by status
    if ($request->filled('status')) {
        $query->where('status', $request->status);
    }

    $salesReturns = $query
        ->latest('id')
        ->paginate(15)
        ->withQueryString();

    return view('sales-returns.index', compact('salesReturns'));
}



    /*
    |--------------------------------------------------------------------------
    | CREATE SALES RETURN
    |--------------------------------------------------------------------------
    */

    public function create()
    {
        return view('sales-returns.create');
    }


    /*
    |--------------------------------------------------------------------------
    | SEARCH ORIGINAL INVOICE
    |--------------------------------------------------------------------------
    */

    public function searchInvoice(Request $request)
    {
        $request->validate([
            'invoice_number' => ['required', 'string', 'max:100'],
        ]);

        $bill = POSBill::with([
            'customer',
            'items.product',
            'items.variant',
        ])
            ->where('invoice_number', $request->invoice_number)
            ->where('status', 'completed')
            ->first();

        if (!$bill) {
            return response()->json([
                'success' => false,
                'message' => 'Completed invoice not found.',
            ], 404);
        }

        $items = [];

        foreach ($bill->items as $item) {

            $alreadyReturned = SalesReturnItem::where(
                'pos_bill_item_id',
                $item->id
            )
                ->whereHas('salesReturn', function ($query) {
                    $query->where('status', 'completed');
                })
                ->sum('return_quantity');

            $soldQuantity = (float) $item->quantity;

            $availableQuantity = max(
                0,
                $soldQuantity - (float) $alreadyReturned
            );

            $items[] = [
                'id' => $item->id,
                'product_id' => $item->product_id,
                'product_variant_id' => $item->product_variant_id,

                'product_name' => $item->product_name,
                'variant_name' => $item->variant_name,

                'sku' => $item->sku,
                'barcode' => $item->barcode,

                'sold_quantity' => $soldQuantity,
                'already_returned' => (float) $alreadyReturned,
                'available_quantity' => $availableQuantity,

                'unit_price' => (float) $item->unit_price,
                'gross_amount' => (float) $item->gross_amount,
                'discount_amount' => (float) $item->discount_amount,
                'taxable_amount' => (float) $item->taxable_amount,

                'gst_rate' => (float) $item->gst_rate,

                'cgst_amount' => (float) $item->cgst_amount,
                'sgst_amount' => (float) $item->sgst_amount,
                'igst_amount' => (float) $item->igst_amount,

                'total_amount' => (float) $item->total_amount,
            ];
        }

        return response()->json([
            'success' => true,

            'bill' => [
                'id' => $bill->id,
                'invoice_number' => $bill->invoice_number,
                'bill_date' => $bill->bill_date,

                'billing_type' => $bill->billing_type,

                'customer_id' => $bill->customer_id,

                'customer' => $bill->customer ? [
                    'id' => $bill->customer->id,
                    'name' => $bill->customer->name,
                    'phone' => $bill->customer->phone,
                    'outstanding' => $bill->customer->outstanding,
                ] : null,

                'grand_total' => (float) $bill->grand_total,
                'paid_amount' => (float) $bill->paid_amount,
                'balance_due' => (float) $bill->balance_due,
            ],

            'items' => $items,
        ]);
    }


    /*
    |--------------------------------------------------------------------------
    | STORE SALES RETURN
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [

            'pos_bill_id' => ['required', 'integer'],

            'return_reason' => ['nullable', 'string', 'max:2000'],

            'items' => ['required', 'array', 'min:1'],

            'items.*.pos_bill_item_id' => [
                'required',
                'integer',
                'distinct'
            ],

            'items.*.return_quantity' => [
                'required',
                'numeric',
                'gt:0'
            ],

            'items.*.stock_status' => [
                'required',
                'in:restock,damaged'
            ],

            'items.*.reason' => [
                'nullable',
                'string',
                'max:1000'
            ],

            'payments' => ['required', 'array', 'min:1'],

            'payments.*.payment_type' => [
                'required',
                'in:cash,upi,bank,credit_note,outstanding_adjustment'
            ],

            'payments.*.amount' => [
                'required',
                'numeric',
                'gt:0'
            ],

            'payments.*.transaction_reference' => [
                'nullable',
                'string',
                'max:255'
            ],

            'payments.*.notes' => [
                'nullable',
                'string'
            ],

        ]);

        $validated = $validator->validate();

        return DB::transaction(function () use ($validated) {

            /*
             * 1. Lock and verify original bill
             */

            $bill = POSBill::with('items')
                ->where('status', 'completed')
                ->lockForUpdate()
                ->findOrFail($validated['pos_bill_id']);

            if ($bill->items->isEmpty()) {
                throw ValidationException::withMessages([
                    'pos_bill_id' => 'Invoice has no items.',
                ]);
            }

            /*
             * 2. Calculate return values from original invoice
             */

            $subtotal = 0;
            $cgstTotal = 0;
            $sgstTotal = 0;
            $igstTotal = 0;
            $grandTotal = 0;

            $preparedItems = [];

            foreach ($validated['items'] as $returnData) {

                $billItem = $bill->items->firstWhere(
                    'id',
                    $returnData['pos_bill_item_id']
                );

                if (!$billItem) {
                    throw ValidationException::withMessages([
                        'items' => 'Invalid invoice item selected.',
                    ]);
                }

                $soldQuantity = (float) $billItem->quantity;
                $returnQuantity = (float) $returnData['return_quantity'];

                if ($soldQuantity <= 0) {
                    throw ValidationException::withMessages([
                        'items' => 'Invalid original invoice quantity.',
                    ]);
                }

                /*
                 * Previously returned quantity
                 */

                $alreadyReturned = (float) SalesReturnItem::where(
                    'pos_bill_item_id',
                    $billItem->id
                )
                    ->whereHas('salesReturn', function ($query) {
                        $query->where('status', 'completed');
                    })
                    ->lockForUpdate()
                    ->sum('return_quantity');

                $availableQuantity = max(
                    0,
                    $soldQuantity - $alreadyReturned
                );

                if ($returnQuantity > $availableQuantity + 0.000001) {
                    throw ValidationException::withMessages([
                        'items' =>
                            "Return quantity exceeds available quantity for {$billItem->product_name}. Available: {$availableQuantity}",
                    ]);
                }

                /*
                 * Proportionate original invoice calculation
                 */

                $ratio = $returnQuantity / $soldQuantity;

                $taxableAmount = round(
                    (float) $billItem->taxable_amount * $ratio,
                    2
                );

                $cgst = round(
                    (float) $billItem->cgst_amount * $ratio,
                    2
                );

                $sgst = round(
                    (float) $billItem->sgst_amount * $ratio,
                    2
                );

                $igst = round(
                    (float) $billItem->igst_amount * $ratio,
                    2
                );

                $lineTotal = round(
                    (float) $billItem->total_amount * $ratio,
                    2
                );

                $subtotal += $taxableAmount;
                $cgstTotal += $cgst;
                $sgstTotal += $sgst;
                $igstTotal += $igst;
                $grandTotal += $lineTotal;

                $preparedItems[] = [
                    'bill_item' => $billItem,
                    'sold_quantity' => $soldQuantity,
                    'return_quantity' => $returnQuantity,
                    'taxable_amount' => $taxableAmount,
                    'cgst_amount' => $cgst,
                    'sgst_amount' => $sgst,
                    'igst_amount' => $igst,
                    'total_amount' => $lineTotal,
                    'stock_status' => $returnData['stock_status'],
                    'reason' => $returnData['reason'] ?? null,
                ];
            }

            $subtotal = round($subtotal, 2);
            $cgstTotal = round($cgstTotal, 2);
            $sgstTotal = round($sgstTotal, 2);
            $igstTotal = round($igstTotal, 2);
            $grandTotal = round($grandTotal, 2);

            if ($grandTotal <= 0) {
                throw ValidationException::withMessages([
                    'items' => 'Invalid return amount.',
                ]);
            }

            /*
             * 3. Validate refund / credit allocation
             */

            $refundAmount = 0;
            $adjustedAmount = 0;
            $paymentTotal = 0;

            foreach ($validated['payments'] as $payment) {

                $amount = round((float) $payment['amount'], 2);

                $paymentTotal += $amount;

                if (in_array($payment['payment_type'], [
                    'cash',
                    'upi',
                    'bank'
                ])) {
                    $refundAmount += $amount;
                } else {
                    $adjustedAmount += $amount;
                }
            }

            $paymentTotal = round($paymentTotal, 2);
            $refundAmount = round($refundAmount, 2);
            $adjustedAmount = round($adjustedAmount, 2);

            if (abs($paymentTotal - $grandTotal) > 0.01) {
                throw ValidationException::withMessages([
                    'payments' =>
                        'Refund and adjustment total must equal the return amount of Rs. ' . number_format($grandTotal, 2),
                ]);
            }

            if ($adjustedAmount > 0 && !$bill->customer_id) {
                throw ValidationException::withMessages([
                    'payments' =>
                        'Credit note and outstanding adjustment require a customer.',
                ]);
            }

            /*
             * 4. Generate return number
             */

            $returnNumber = 'SR-' .
                now()->format('Ymd') . '-' .
                Str::upper(Str::random(6));

            /*
             * 5. Determine full or partial return
             */

            $isFullReturn = true;

            foreach ($bill->items as $originalItem) {

                $previousQuantity = (float) SalesReturnItem::where(
                    'pos_bill_item_id',
                    $originalItem->id
                )
                    ->whereHas('salesReturn', function ($query) {
                        $query->where('status', 'completed');
                    })
                    ->sum('return_quantity');

                $newQuantity = 0;

                foreach ($preparedItems as $prepared) {
                    if ($prepared['bill_item']->id == $originalItem->id) {
                        $newQuantity = $prepared['return_quantity'];
                        break;
                    }
                }

                if (
                    ($previousQuantity + $newQuantity)
                    < ((float) $originalItem->quantity - 0.000001)
                ) {
                    $isFullReturn = false;
                    break;
                }
            }

            /*
             * 6. Create sales return header
             */

            $salesReturn = SalesReturn::create([

                'pos_bill_id' => $bill->id,
                'customer_id' => $bill->customer_id,

                'return_number' => $returnNumber,
                'return_date' => now()->toDateString(),

                'return_type' => $isFullReturn ? 'full' : 'partial',

                'return_reason' => $validated['return_reason'] ?? null,

                'subtotal' => $subtotal,

                'cgst_amount' => $cgstTotal,
                'sgst_amount' => $sgstTotal,
                'igst_amount' => $igstTotal,

                'total_amount' => $grandTotal,

                'refund_amount' => $refundAmount,
                'adjusted_amount' => $adjustedAmount,

                'status' => 'completed',

                'created_by' => Auth::id(),
            ]);

            /*
             * 7. Save return items and update stock
             */

            foreach ($preparedItems as $prepared) {

                $billItem = $prepared['bill_item'];

                $returnItem = SalesReturnItem::create([

                    'sales_return_id' => $salesReturn->id,

                    'pos_bill_item_id' => $billItem->id,

                    'product_id' => $billItem->product_id,
                    'product_variant_id' => $billItem->product_variant_id,

                    'product_name' => $billItem->product_name,
                    'variant_name' => $billItem->variant_name,

                    'sold_quantity' => $prepared['sold_quantity'],
                    'return_quantity' => $prepared['return_quantity'],

                    'unit_price' => $billItem->unit_price,
                    'gst_rate' => $billItem->gst_rate,

                    'cgst_amount' => $prepared['cgst_amount'],
                    'sgst_amount' => $prepared['sgst_amount'],
                    'igst_amount' => $prepared['igst_amount'],

                    'total_amount' => $prepared['total_amount'],

                    'stock_status' => $prepared['stock_status'],

                    'reason' => $prepared['reason'],
                ]);

                /*
                 * Restock sellable inventory only.
                 */

                $inventoryQuery = Inventory::where(
                    'product_id',
                    $billItem->product_id
                );

                if ($billItem->product_variant_id) {
                    $inventoryQuery->where(
                        'product_variant_id',
                        $billItem->product_variant_id
                    );
                } else {
                    $inventoryQuery->whereNull('product_variant_id');
                }

                $inventoryQuery->whereNull('product_batch_id');

                $inventory = $inventoryQuery
                    ->lockForUpdate()
                    ->first();

                if ($prepared['stock_status'] === 'restock') {

                    if (!$inventory) {
                        throw ValidationException::withMessages([
                            'items' =>
                                "Inventory record not found for {$billItem->product_name}.",
                        ]);
                    }

                    $beforeQuantity = (float) $inventory->quantity;

                    $returnQuantity = $prepared['return_quantity'];

                    $afterQuantity = $beforeQuantity + $returnQuantity;

                    $unitCost = (float) $inventory->average_cost;

                    $inventory->quantity = $afterQuantity;

                    $inventory->save();

                    StockLedger::create([

                        'inventory_id' => $inventory->id,

                        'transaction_type' => 'sales_return',

                        'reference_type' => SalesReturn::class,
                        'reference_id' => $salesReturn->id,
                        'reference_number' => $salesReturn->return_number,

                        'quantity_in' => $returnQuantity,
                        'quantity_out' => 0,

                        'before_quantity' => $beforeQuantity,
                        'after_quantity' => $afterQuantity,

                        'unit_cost' => $unitCost,

                        'total_cost' => round(
                            $returnQuantity * $unitCost,
                            2
                        ),

                        'notes' => 'Sales Return Restock - ' .
                            $bill->invoice_number,

                        'created_by' => Auth::id(),
                    ]);
                } else {

                    /*
                     * Damaged quantity is NOT added to sellable inventory.
                     * A zero-movement ledger entry keeps an audit reference.
                     */

                    if ($inventory) {

                        $currentQuantity = (float) $inventory->quantity;

                        StockLedger::create([

                            'inventory_id' => $inventory->id,

                            'transaction_type' => 'sales_return_damaged',

                            'reference_type' => SalesReturn::class,
                            'reference_id' => $salesReturn->id,
                            'reference_number' => $salesReturn->return_number,

                            'quantity_in' => 0,
                            'quantity_out' => 0,

                            'before_quantity' => $currentQuantity,
                            'after_quantity' => $currentQuantity,

                            'unit_cost' => (float) $inventory->average_cost,

                            'total_cost' => 0,

                            'notes' =>
                                'Damaged return quantity: ' .
                                $prepared['return_quantity'] .
                                '. Not added to sellable stock. Invoice: ' .
                                $bill->invoice_number,

                            'created_by' => Auth::id(),
                        ]);
                    }
                }
            }

            /*
             * 8. Save refund and adjustment records
             */

            foreach ($validated['payments'] as $payment) {

                SalesReturnPayment::create([

                    'sales_return_id' => $salesReturn->id,

                    'payment_type' => $payment['payment_type'],

                    'amount' => round((float) $payment['amount'], 2),

                    'transaction_reference' =>
                        $payment['transaction_reference'] ?? null,

                    'notes' => $payment['notes'] ?? null,

                    'paid_at' => now(),

                    'created_by' => Auth::id(),
                ]);
            }

            /*
             * 9. Update customer ledger for credit / outstanding adjustment
             */

            if ($adjustedAmount > 0 && $bill->customer_id) {

                $customer = Customer::lockForUpdate()
                    ->findOrFail($bill->customer_id);

                $newBalance = round(
                    (float) $customer->outstanding - $adjustedAmount,
                    2
                );

                CustomerLedgerEntry::create([

                    'customer_id' => $customer->id,

                    'entry_type' => 'sales_return',

                    'reference_type' => SalesReturn::class,
                    'reference_id' => $salesReturn->id,

                    'entry_number' => $salesReturn->return_number,

                    'entry_date' => now()->toDateString(),

                    'description' =>
                        'Sales Return / Credit Adjustment - ' .
                        $salesReturn->return_number,

                    'debit' => 0,

                    'credit' => $adjustedAmount,

                    'balance' => $newBalance,
                ]);
            }

            return redirect()
                ->route('sales-returns.show', $salesReturn->id)
                ->with(
                    'success',
                    'Sales return completed successfully. Return No: ' .
                    $salesReturn->return_number
                );
        });
    }


    /*
    |--------------------------------------------------------------------------
    | SHOW SALES RETURN
    |--------------------------------------------------------------------------
    */

    public function show(SalesReturn $salesReturn)
    {
        $salesReturn->load([
            'bill',
            'customer',
            'creator',
            'items.billItem',
            'items.product',
            'items.variant',
            'payments',
        ]);

        return view('sales-returns.show', compact('salesReturn'));
    }


    /*
    |--------------------------------------------------------------------------
    | SALES RETURN RECEIPT
    |--------------------------------------------------------------------------
    */

    public function receipt(SalesReturn $salesReturn)
    {
        $salesReturn->load([
            'bill',
            'customer',
            'creator',
            'items',
            'payments',
        ]);

        return view('sales-returns.receipt', compact('salesReturn'));
    }
}
