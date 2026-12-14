<?php

namespace App\Http\Controllers;

use App\Models\PurchaseInvoice;
use App\Models\PurchaseInvoiceItem;
use App\Models\Supplier;
use App\Models\Product;
use App\Models\Inventory;
use App\Models\StockLedger;
use App\Models\SupplierLedger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PurchaseInvoiceController extends Controller
{
    public function index()
    {
        $invoices = PurchaseInvoice::with('supplier')
            ->latest('invoice_date')
            ->paginate(15);

        return view('purchase-invoices.index', compact('invoices'));
    }

    public function create()
    {
        $suppliers = Supplier::where('is_active', 1)
            ->orderBy('supplier_name')
            ->get();

        $products = Product::orderBy('product_name')->get();

        return view('purchase-invoices.create', compact(
            'suppliers',
            'products'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'supplier_id' => 'required|exists:suppliers,id',
            'invoice_number' => 'required|string|max:255|unique:purchase_invoices,invoice_number',
            'invoice_date' => 'required|date',
            'due_date' => 'nullable|date|after_or_equal:invoice_date',
            'discount' => 'nullable|numeric|min:0',
            'tax_amount' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string',

            'items' => 'required|array|min:1',
            'items.*.product_id' => 'nullable|exists:products,id',
            'items.*.product_name' => 'required|string|max:255',
            'items.*.quantity' => 'required|numeric|min:0.001',
            'items.*.unit' => 'required|string|max:50',
            'items.*.unit_price' => 'required|numeric|min:0',
            'items.*.tax_percent' => 'nullable|numeric|min:0|max:100',
        ]);

        DB::transaction(function () use ($validated) {

            // Verify supplier belongs to the current shop/branch scope.
            $supplier = Supplier::findOrFail($validated['supplier_id']);

            $subtotal = 0;

            foreach ($validated['items'] as $item) {
                $subtotal +=
                    (float) $item['quantity'] *
                    (float) $item['unit_price'];
            }

            $discount = (float) ($validated['discount'] ?? 0);
            $taxAmount = (float) ($validated['tax_amount'] ?? 0);

            $total = max(0, $subtotal - $discount + $taxAmount);

            // Create purchase invoice.
            $invoice = PurchaseInvoice::create([
                'supplier_id' => $supplier->id,
                'invoice_number' => $validated['invoice_number'],
                'invoice_date' => $validated['invoice_date'],
                'due_date' => $validated['due_date'] ?? null,
                'subtotal' => $subtotal,
                'discount' => $discount,
                'tax_amount' => $taxAmount,
                'total_amount' => $total,
                'status' => 'unpaid',
                'notes' => $validated['notes'] ?? null,
            ]);

            // Save invoice items and update inventory.
            foreach ($validated['items'] as $item) {

                $quantity = (float) $item['quantity'];
                $unitPrice = (float) $item['unit_price'];

                $lineTotal = $quantity * $unitPrice;

                $product = null;

                if (!empty($item['product_id'])) {
                    // findOrFail respects the Product branch global scope.
                    $product = Product::findOrFail($item['product_id']);
                }

                PurchaseInvoiceItem::create([
                    'purchase_invoice_id' => $invoice->id,
                    'product_id' => $product?->id,
                    'product_name' => $item['product_name'],
                    'quantity' => $quantity,
                    'unit' => $item['unit'],
                    'unit_price' => $unitPrice,
                    'tax_percent' => $item['tax_percent'] ?? 0,
                    'line_total' => $lineTotal,
                ]);

                // Items without a linked product are invoice-only items.
                if (!$product) {
                    continue;
                }

                // Find existing inventory for this product.
                $inventory = Inventory::where('product_id', $product->id)
                    ->whereNull('product_variant_id')
                    ->whereNull('product_batch_id')
                    ->lockForUpdate()
                    ->first();

                if (!$inventory) {
                    $inventory = Inventory::create([
                        'product_id' => $product->id,
                        'product_variant_id' => null,
                        'product_batch_id' => null,
                        'opening_stock' => 0,
                        'quantity' => 0,
                        'reserved_quantity' => 0,
                        'minimum_stock' => 0,
                        'average_cost' => 0,
                        'last_purchase_price' => 0,
                    ]);
                }

                $beforeQuantity = (float) $inventory->quantity;
                $afterQuantity = $beforeQuantity + $quantity;

                // Calculate weighted average purchase cost.
                $oldAverageCost = (float) $inventory->average_cost;

                if ($afterQuantity > 0) {
                    $newAverageCost = (
                        ($beforeQuantity * $oldAverageCost) +
                        ($quantity * $unitPrice)
                    ) / $afterQuantity;
                } else {
                    $newAverageCost = $unitPrice;
                }

                $inventory->quantity = $afterQuantity;
                $inventory->average_cost = round($newAverageCost, 2);
                $inventory->last_purchase_price = $unitPrice;
                $inventory->save();

                // Create stock ledger entry.
                StockLedger::create([
                    'inventory_id' => $inventory->id,
                    'transaction_type' => 'purchase',
                    'reference_type' => 'purchase_invoice',
                    'reference_id' => $invoice->id,
                    'reference_number' => $invoice->invoice_number,
                    'quantity_in' => $quantity,
                    'quantity_out' => 0,
                    'before_quantity' => $beforeQuantity,
                    'after_quantity' => $afterQuantity,
                    'unit_cost' => $unitPrice,
                    'total_cost' => $lineTotal,
                    'notes' => 'Stock received against Purchase Invoice ' .
                        $invoice->invoice_number,
                    'created_by' => auth()->id(),
                ]);
            }

            // Mark stock receipt for this newly created invoice.
            $invoice->stock_received_at = now();
            $invoice->save();

            // Create supplier ledger debit entry.
            SupplierLedger::create([
                'supplier_id' => $supplier->id,
                'transaction_date' => $validated['invoice_date'],
                'transaction_type' => 'purchase',
                'reference_no' => $invoice->invoice_number,
                'description' => 'Purchase Invoice ' .
                    $invoice->invoice_number,
                'debit' => $total,
                'credit' => 0,
                'balance' => 0,
            ]);
        });

        return redirect()
            ->route('purchase-invoices.index')
            ->with('success', 'Purchase Invoice created and stock received successfully.');
    }

    public function show(PurchaseInvoice $purchaseInvoice)
    {
        $purchaseInvoice->load([
            'supplier',
            'items',
            'allocations.payment',
        ]);

        return view('purchase-invoices.show', compact('purchaseInvoice'));
    }
}
