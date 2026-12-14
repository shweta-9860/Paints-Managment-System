<?php

namespace App\Http\Controllers;

use App\Models\PurchaseInvoice;
use App\Models\PurchaseInvoiceItem;
use App\Models\PurchaseReturn;
use App\Models\PurchaseReturnItem;
use App\Models\Inventory;
use App\Models\StockLedger;
use App\Models\SupplierLedger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Str;

class PurchaseReturnController extends Controller
{
    public function index()
    {
        $purchaseReturns = PurchaseReturn::with([
            'purchaseInvoice',
            'supplier',
            'creator',
        ])
            ->latest('return_date')
            ->paginate(15);

        return view('purchase-returns.index', compact('purchaseReturns'));
    }

    public function create()
    {
        $invoices = PurchaseInvoice::with([
            'supplier',
            'items',
        ])
            ->whereNotNull('stock_received_at')
            ->whereHas('items', function ($query) {
                $query->whereNotNull('product_id');
            })
            ->latest('invoice_date')
            ->get();

        return view('purchase-returns.create', compact('invoices'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'purchase_invoice_id' => 'required|integer',
            'return_date' => 'required|date',
            'reason' => 'required|string|max:1000',
            'notes' => 'nullable|string|max:2000',

            'items' => 'required|array|min:1',
            'items.*.purchase_invoice_item_id' => 'required|integer',
            'items.*.quantity' => 'required|numeric|min:0.001',
        ]);

        DB::transaction(function () use ($validated) {

            $invoice = PurchaseInvoice::whereKey(
                $validated['purchase_invoice_id']
            )
                ->lockForUpdate()
                ->firstOrFail();

            // Do not allow returns against unverified legacy invoices.
            if (!$invoice->stock_received_at) {
                throw ValidationException::withMessages([
                    'purchase_invoice_id' =>
                        'Stock receipt is not recorded for this invoice. Please verify the original stock before processing a return.',
                ]);
            }

            $invoice->load('supplier');

            $subtotal = 0;
            $taxAmount = 0;
            $returnItems = [];

            foreach ($validated['items'] as $submittedItem) {

                $invoiceItem = PurchaseInvoiceItem::whereKey(
                    $submittedItem['purchase_invoice_item_id']
                )
                    ->where('purchase_invoice_id', $invoice->id)
                    ->lockForUpdate()
                    ->first();

                if (!$invoiceItem || !$invoiceItem->product_id) {
                    throw ValidationException::withMessages([
                        'items' =>
                            'Invalid invoice item or product is not linked to inventory.',
                    ]);
                }

                $quantity = (float) $submittedItem['quantity'];

                // Quantity already returned on completed returns.
                $alreadyReturned = (float) PurchaseReturnItem::where(
                    'purchase_invoice_item_id',
                    $invoiceItem->id
                )
                    ->whereHas('purchaseReturn', function ($query) {
                        $query->where('status', 'completed');
                    })
                    ->sum('quantity');

                $remainingQuantity = max(
                    0,
                    (float) $invoiceItem->quantity - $alreadyReturned
                );

                if ($quantity > $remainingQuantity) {
                    throw ValidationException::withMessages([
                        'items' =>
                            "Return quantity exceeds remaining quantity for {$invoiceItem->product_name}. Remaining: {$remainingQuantity}",
                    ]);
                }

                $lineTotal = $quantity * (float) $invoiceItem->unit_price;

                $lineTax = $lineTotal *
                    ((float) $invoiceItem->tax_percent / 100);

                $subtotal += $lineTotal;
                $taxAmount += $lineTax;

                $returnItems[] = [
                    'invoice_item' => $invoiceItem,
                    'quantity' => $quantity,
                    'line_total' => $lineTotal,
                ];
            }

            if (empty($returnItems)) {
                throw ValidationException::withMessages([
                    'items' => 'Please select at least one valid product to return.',
                ]);
            }

            // Prorate invoice discount over the returned item value.
            $invoiceSubtotal = (float) $invoice->subtotal;
            $invoiceDiscount = (float) $invoice->discount;

            $discountShare = $invoiceSubtotal > 0
                ? min(
                    $subtotal,
                    $invoiceDiscount * ($subtotal / $invoiceSubtotal)
                )
                : 0;

            $netSubtotal = max(0, $subtotal - $discountShare);
            $taxAmount = round($taxAmount, 2);
            $netSubtotal = round($netSubtotal, 2);
            $total = round($netSubtotal + $taxAmount, 2);

            $debitNoteNumber = 'DN-' .
                now()->format('YmdHis') . '-' .
                Str::upper(Str::random(5));

            $purchaseReturn = PurchaseReturn::create([
                'purchase_invoice_id' => $invoice->id,
                'supplier_id' => $invoice->supplier_id,
                'debit_note_number' => $debitNoteNumber,
                'return_date' => $validated['return_date'],
                'reason' => $validated['reason'],
                'subtotal' => $netSubtotal,
                'tax_amount' => $taxAmount,
                'total_amount' => $total,
                'status' => 'completed',
                'notes' => $validated['notes'] ?? null,
                'created_by' => auth()->id(),
            ]);

            foreach ($returnItems as $returnItem) {

                $invoiceItem = $returnItem['invoice_item'];
                $quantity = $returnItem['quantity'];
                $lineTotal = $returnItem['line_total'];

                PurchaseReturnItem::create([
                    'purchase_return_id' => $purchaseReturn->id,
                    'purchase_invoice_item_id' => $invoiceItem->id,
                    'product_id' => $invoiceItem->product_id,
                    'product_name' => $invoiceItem->product_name,
                    'quantity' => $quantity,
                    'unit' => $invoiceItem->unit,
                    'unit_price' => $invoiceItem->unit_price,
                    'tax_percent' => $invoiceItem->tax_percent,
                    'line_total' => $lineTotal,
                ]);

                $inventory = Inventory::where(
                    'product_id',
                    $invoiceItem->product_id
                )
                    ->whereNull('product_variant_id')
                    ->whereNull('product_batch_id')
                    ->lockForUpdate()
                    ->first();

                if (!$inventory) {
                    throw ValidationException::withMessages([
                        'items' =>
                            "Inventory record not found for {$invoiceItem->product_name}.",
                    ]);
                }

                $beforeQuantity = (float) $inventory->quantity;

                if ($beforeQuantity < $quantity) {
                    throw ValidationException::withMessages([
                        'items' =>
                            "Insufficient stock to process return for {$invoiceItem->product_name}. Available: {$beforeQuantity}",
                    ]);
                }

                $afterQuantity = $beforeQuantity - $quantity;

                $inventory->quantity = $afterQuantity;
                $inventory->save();

                StockLedger::create([
                    'inventory_id' => $inventory->id,
                    'transaction_type' => 'purchase_return',
                    'reference_type' => 'purchase_return',
                    'reference_id' => $purchaseReturn->id,
                    'reference_number' => $debitNoteNumber,
                    'quantity_in' => 0,
                    'quantity_out' => $quantity,
                    'before_quantity' => $beforeQuantity,
                    'after_quantity' => $afterQuantity,
                    'unit_cost' => $invoiceItem->unit_price,
                    'total_cost' => $lineTotal,
                    'notes' => 'Purchase return against invoice ' .
                        $invoice->invoice_number,
                    'created_by' => auth()->id(),
                ]);
            }

            // Supplier ledger credit reduces the payable amount.
            SupplierLedger::create([
                'supplier_id' => $invoice->supplier_id,
                'transaction_date' => $validated['return_date'],
                'transaction_type' => 'purchase_return',
                'reference_no' => $debitNoteNumber,
                'description' => 'Purchase Return against Invoice ' .
                    $invoice->invoice_number,
                'debit' => 0,
                'credit' => $total,
                'balance' => 0,
            ]);
        });

        return redirect()
            ->route('purchase-returns.index')
            ->with('success', 'Purchase Return processed successfully.');
    }

    public function show(PurchaseReturn $purchaseReturn)
    {
        $purchaseReturn->load([
            'purchaseInvoice',
            'supplier',
            'items',
            'creator',
        ]);

        return view('purchase-returns.show', compact('purchaseReturn'));
    }
}
