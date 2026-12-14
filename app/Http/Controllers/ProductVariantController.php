<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProductVariantController extends Controller
{
    public function index(Product $product)
    {
        $variants = $product->variants()
            ->latest()
            ->paginate(10);

        return view('product_variants.all', compact(
            'product',
            'variants'
        ));
    }

    public function create(Product $product)
    {
        return view('product_variants.create', compact('product'));
    }

    public function store(Request $request, Product $product)
    {
        $validated = $request->validate([
            'variant_name' => 'required|string|max:255',
            'size' => 'nullable|string|max:100',
            'base' => 'nullable|string|max:100',
            'finish' => 'nullable|string|max:100',
            'shade' => 'nullable|string|max:100',
            'sku' => 'required|string|max:100|unique:product_variants,sku',
            'purchase_price' => 'required|numeric|min:0',
            'selling_price' => 'required|numeric|min:0',
            'mrp' => 'required|numeric|min:0',
            'stock_quantity' => 'required|integer|min:0',
            'min_stock' => 'required|integer|min:0',
            'status' => 'nullable|boolean',
        ]);

        $validated['status'] = $request->boolean('status');
        $validated['barcode'] = $this->generateUniqueBarcode();

        $product->variants()->create($validated);

        return redirect()
            ->route('products.variants.index', $product)
            ->with('success', 'Product variant created successfully with barcode.');
    }

    public function edit(Product $product, ProductVariant $variant)
    {
        abort_if($variant->product_id !== $product->id, 404);

        return view('product_variants.edit', compact(
            'product',
            'variant'
        ));
    }

    public function update(
        Request $request,
        Product $product,
        ProductVariant $variant
    ) {
        abort_if($variant->product_id !== $product->id, 404);

        $validated = $request->validate([
            'variant_name' => 'required|string|max:255',
            'size' => 'nullable|string|max:100',
            'base' => 'nullable|string|max:100',
            'finish' => 'nullable|string|max:100',
            'shade' => 'nullable|string|max:100',
            'sku' => [
                'required',
                'string',
                'max:100',
                Rule::unique('product_variants', 'sku')->ignore($variant->id),
            ],
            'purchase_price' => 'required|numeric|min:0',
            'selling_price' => 'required|numeric|min:0',
            'mrp' => 'required|numeric|min:0',
            'stock_quantity' => 'required|integer|min:0',
            'min_stock' => 'required|integer|min:0',
            'status' => 'nullable|boolean',
        ]);

        $validated['status'] = $request->boolean('status');

        // Generate a barcode for older variants that do not have one.
        if (empty($variant->barcode)) {
            $validated['barcode'] = $this->generateUniqueBarcode();
        }

        $variant->update($validated);

        return redirect()
            ->route('products.variants.index', $product)
            ->with('success', 'Product variant updated successfully.');
    }

    public function destroy(Product $product, ProductVariant $variant)
    {
        abort_if($variant->product_id !== $product->id, 404);

        $variant->delete();

        return redirect()
            ->route('products.variants.index', $product)
            ->with('success', 'Product variant deleted successfully.');
    }

    public function allVariants()
    {
        $variants = ProductVariant::with('product')
            ->latest()
            ->paginate(10);

        return view('product_variants.all', compact('variants'));
    }

    public function globalCreate()
    {
        $products = Product::orderBy('product_name')->get();

        return view('product_variants.global-create', compact('products'));
    }

    public function globalStore(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'variant_name' => 'required|string|max:255',
            'size' => 'nullable|string|max:100',
            'base' => 'nullable|string|max:100',
            'finish' => 'nullable|string|max:100',
            'shade' => 'nullable|string|max:100',
            'sku' => 'required|string|max:100|unique:product_variants,sku',
            'purchase_price' => 'required|numeric|min:0',
            'selling_price' => 'required|numeric|min:0',
            'mrp' => 'required|numeric|min:0',
            'stock_quantity' => 'required|integer|min:0',
            'min_stock' => 'required|integer|min:0',
            'status' => 'nullable|boolean',
        ]);

        $validated['status'] = $request->boolean('status');
        $validated['barcode'] = $this->generateUniqueBarcode();

        ProductVariant::create($validated);

        return redirect()
            ->route('products.variants.all')
            ->with('success', 'Product variant created successfully with barcode!');
    }

    /**
     * Generate a unique Code 128 barcode value.
     */
    private function generateUniqueBarcode(): string
    {
        do {
            $barcode = 'VAR-' . random_int(100000000000, 999999999999);

            $productExists = Product::where('barcode', $barcode)->exists();

            $variantExists = ProductVariant::where('barcode', $barcode)->exists();

        } while ($productExists || $variantExists);

        return $barcode;
    }
}
