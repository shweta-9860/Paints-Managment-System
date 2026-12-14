<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductBatch;
use App\Models\ProductVariant;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProductBatchController extends Controller
{
   public function index()
{
    $today = now()->startOfDay();
    $next30Days = now()->addDays(30)->endOfDay();

    $totalBatches = ProductBatch::count();

    $activeBatches = ProductBatch::where('status', true)->count();

    $expiredBatches = ProductBatch::whereNotNull('expiry_date')
        ->whereDate('expiry_date', '<', $today->toDateString())
        ->count();

    $expiringBatches = ProductBatch::whereNotNull('expiry_date')
        ->whereDate('expiry_date', '>=', $today->toDateString())
        ->whereDate('expiry_date', '<=', $next30Days->toDateString())
        ->count();

    $batches = ProductBatch::with(['product', 'variant'])
        ->latest()
        ->paginate(10);

    return view('product_batches.index', compact(
        'batches',
        'totalBatches',
        'activeBatches',
        'expiredBatches',
        'expiringBatches'
    ));
}
    public function create()
    {
        $products = Product::orderBy('product_name')->get();
        $variants = ProductVariant::with('product')->get();

        return view('product_batches.create', compact('products', 'variants'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'variant_id' => 'nullable|exists:product_variants,id',
            'batch_number' => 'required|string|max:100|unique:product_batches,batch_number',
            'manufacture_date' => 'nullable|date',
            'expiry_date' => 'nullable|date|after_or_equal:manufacture_date',
            'purchase_quantity' => 'required|numeric|min:0.001',
            'available_quantity' => 'required|numeric|min:0',
            'purchase_price' => 'required|numeric|min:0',
            'supplier_id' => 'nullable|integer',
            'status' => 'nullable|boolean',
        ]);

        if (!empty($validated['variant_id'])) {
            $variant = ProductVariant::findOrFail($validated['variant_id']);

            if ($variant->product_id != $validated['product_id']) {
                return back()->withInput()->withErrors([
                    'variant_id' => 'Selected variant does not belong to this product.'
                ]);
            }
        }

        $validated['status'] = $request->boolean('status');

        ProductBatch::create($validated);

        return redirect()->route('product-batches.index')
            ->with('success', 'Product batch created successfully.');
    }

    public function edit(ProductBatch $batch)
    {
        $products = Product::orderBy('product_name')->get();
        $variants = ProductVariant::with('product')->get();

        return view('product_batches.edit', compact(
            'batch', 'products', 'variants'
        ));
    }

    public function update(Request $request, ProductBatch $batch)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'variant_id' => 'nullable|exists:product_variants,id',
            'batch_number' => [
                'required',
                'string',
                'max:100',
                Rule::unique('product_batches', 'batch_number')->ignore($batch->id),
            ],
            'manufacture_date' => 'nullable|date',
            'expiry_date' => 'nullable|date|after_or_equal:manufacture_date',
            'purchase_quantity' => 'required|numeric|min:0.001',
            'available_quantity' => 'required|numeric|min:0',
            'purchase_price' => 'required|numeric|min:0',
            'supplier_id' => 'nullable|integer',
            'status' => 'nullable|boolean',
        ]);

        if (!empty($validated['variant_id'])) {
            $variant = ProductVariant::findOrFail($validated['variant_id']);

            if ($variant->product_id != $validated['product_id']) {
                return back()->withInput()->withErrors([
                    'variant_id' => 'Selected variant does not belong to this product.'
                ]);
            }
        }

        $validated['status'] = $request->boolean('status');

        $batch->update($validated);

        return redirect()->route('product-batches.index')
            ->with('success', 'Product batch updated successfully.');
    }

    public function destroy(ProductBatch $batch)
    {
        $batch->delete();

        return redirect()->route('product-batches.index')
            ->with('success', 'Product batch deleted successfully.');
    }
}
