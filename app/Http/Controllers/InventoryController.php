<?php

namespace App\Http\Controllers;

use App\Models\Inventory;
use App\Models\StockLedger;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InventoryController extends Controller
{
    public function index(Request $request)
    {
        $query = Inventory::with(['product', 'variant', 'batch']);

        if ($request->filled('search')) {
            $search = $request->search;

            $query->whereHas('product', function ($q) use ($search) {
                $q->where('product_name', 'like', "%{$search}%");
            });
        }

        $inventories = $query->latest()->paginate(15)->withQueryString();

        $totalStock = Inventory::sum('quantity');

        $stockValue = Inventory::selectRaw(
            'SUM(quantity * average_cost) as total'
        )->value('total') ?? 0;

        $lowStock = Inventory::whereColumn(
            'quantity', '<=', 'minimum_stock'
        )->where('quantity', '>', 0)->count();

        $outOfStock = Inventory::where('quantity', '<=', 0)->count();

        return view('inventory.index', compact(
            'inventories',
            'totalStock',
            'stockValue',
            'lowStock',
            'outOfStock'
        ));
    }

    public function openingCreate()
    {
        $products = Product::with('variants')
            ->orderBy('product_name')
            ->get();

        return view('inventory.opening', compact('products'));
    }

    public function openingStore(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'product_variant_id' => 'nullable|integer|exists:product_variants,id',
            'opening_stock' => 'required|numeric|min:0.001',
            'minimum_stock' => 'nullable|numeric|min:0',
            'unit_cost' => 'required|numeric|min:0',
            'notes' => 'nullable|string|max:1000',
        ]);

        // Verify that the selected variant belongs to the selected product.
        if (!empty($validated['product_variant_id'])) {
            $variantExists = ProductVariant::where(
                'id',
                $validated['product_variant_id']
            )->where(
                'product_id',
                $validated['product_id']
            )->exists();

            if (!$variantExists) {
                return back()
                    ->withErrors([
                        'product_variant_id' => 'Selected variant does not belong to this product.'
                    ])
                    ->withInput();
            }
        }

        // Prevent duplicate inventory entries.
        $duplicateQuery = Inventory::where(
            'product_id',
            $validated['product_id']
        );

        if (!empty($validated['product_variant_id'])) {
            $duplicateQuery->where(
                'product_variant_id',
                $validated['product_variant_id']
            );
        } else {
            $duplicateQuery->whereNull('product_variant_id');
        }

        if ($duplicateQuery->exists()) {
            return back()
                ->withErrors([
                    'product_variant_id' => 'Inventory already exists for this product and variant.'
                ])
                ->withInput();
        }

        DB::transaction(function () use ($validated) {

            $inventory = Inventory::create([
                'product_id' => $validated['product_id'],
                'product_variant_id' => $validated['product_variant_id'] ?? null,
                'opening_stock' => $validated['opening_stock'],
                'quantity' => $validated['opening_stock'],
                'minimum_stock' => $validated['minimum_stock'] ?? 0,
                'average_cost' => $validated['unit_cost'],
                'last_purchase_price' => $validated['unit_cost'],
            ]);

            StockLedger::create([
                'inventory_id' => $inventory->id,
                'transaction_type' => 'opening_stock',
                'quantity_in' => $validated['opening_stock'],
                'quantity_out' => 0,
                'before_quantity' => 0,
                'after_quantity' => $validated['opening_stock'],
                'unit_cost' => $validated['unit_cost'],
                'total_cost' => $validated['opening_stock'] * $validated['unit_cost'],
                'notes' => $validated['notes'] ?? 'Opening stock entry',
                'created_by' => auth()->id(),
            ]);
        });

        return redirect()->route('inventory.index')
            ->with('success', 'Opening stock added successfully.');
    }

    public function ledger(Request $request)
    {
        $query = StockLedger::with(['inventory.product', 'user']);

        if ($request->filled('search')) {
            $search = $request->search;

            $query->whereHas('inventory.product', function ($q) use ($search) {
                $q->where('product_name', 'like', "%{$search}%");
            });
        }

        $ledgers = $query->latest()->paginate(20)->withQueryString();

        return view('inventory.ledger', compact('ledgers'));
    }
}
