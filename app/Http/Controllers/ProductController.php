<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Brand;
use App\Models\Category;
use App\Models\User;
use App\Models\Branch;
use App\Notifications\SystemNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::query();

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('product_name', 'like', "%{$search}%")
                    ->orWhere('sku', 'like', "%{$search}%")
                    ->orWhere('barcode', 'like', "%{$search}%")
                    ->orWhere('brand', 'like', "%{$search}%")
                    ->orWhere('category', 'like', "%{$search}%");
            });
        }

        if ($request->filled('brand')) {
            $query->where('brand', $request->brand);
        }

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        if ($request->stock_status === 'low') {
            $query->whereColumn('stock_quantity', '<=', 'min_stock');
        }

        if ($request->stock_status === 'available') {
            $query->whereColumn('stock_quantity', '>', 'min_stock');
        }

        $products = $query->latest()->paginate(10)->withQueryString();

        $totalProducts = Product::count();
        $totalStock = Product::sum('stock_quantity');

        $lowStockProducts = Product::whereColumn(
            'stock_quantity',
            '<=',
            'min_stock'
        )->count();

        $totalBrands = Product::whereNotNull('brand')
            ->where('brand', '!=', '')
            ->distinct()
            ->count('brand');

        return view('products.index', compact(
            'products',
            'totalProducts',
            'totalStock',
            'lowStockProducts',
            'totalBrands'
        ));
    }

    public function create()
    {
        $brands = Brand::where('is_active', true)
            ->orderBy('brand_name')
            ->get();

        $categories = Category::where('is_active', true)
            ->orderBy('category_name')
            ->get();

        return view('products.create', compact(
            'brands',
            'categories'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_name' => 'required|string|max:255',
            'sku' => 'required|string|max:255|unique:products,sku',
            'brand' => 'nullable|string|max:255',
            'category' => 'nullable|string|max:255',
            'hsn_code' => 'nullable|string|max:20',
            'gst_rate' => 'required|numeric|min:0|max:100',
            'mrp' => 'required|numeric|min:0',
            'unit' => 'required|string|max:50',
            'purchase_price' => 'required|numeric|min:0',
            'selling_price' => 'required|numeric|min:0',
            'stock_quantity' => 'required|numeric|min:0',
            'min_stock' => 'required|numeric|min:0',
        ]);

        $validated['barcode'] = $this->generateUniqueBarcode();

        $product = Product::create($validated);

        // Notify when a newly created product has low stock
        if ((float) $product->stock_quantity <= (float) $product->min_stock) {
            $this->notifyLowStock($product);
        }

        return redirect()
            ->route('products.index')
            ->with('success', 'Product created successfully!');
    }

    public function edit(Product $product)
    {
        $brands = Brand::where('is_active', true)
            ->orderBy('brand_name')
            ->get();

        $categories = Category::where('is_active', true)
            ->orderBy('category_name')
            ->get();

        return view('products.edit', compact(
            'product',
            'brands',
            'categories'
        ));
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'product_name' => 'required|string|max:255',

            'sku' => [
                'required',
                'string',
                'max:255',
                Rule::unique('products', 'sku')->ignore($product->id),
            ],

            'brand' => 'nullable|string|max:255',
            'category' => 'nullable|string|max:255',
            'hsn_code' => 'nullable|string|max:20',
            'gst_rate' => 'required|numeric|min:0|max:100',
            'mrp' => 'required|numeric|min:0',
            'unit' => 'required|string|max:50',
            'purchase_price' => 'required|numeric|min:0',
            'selling_price' => 'required|numeric|min:0',
            'stock_quantity' => 'required|numeric|min:0',
            'min_stock' => 'required|numeric|min:0',
        ]);

        $oldStock = (float) $product->stock_quantity;
        $oldMinStock = (float) $product->min_stock;

        $product->update($validated);

        $newStock = (float) $product->stock_quantity;
        $newMinStock = (float) $product->min_stock;

        // Alert only when stock crosses from above minimum to low stock
        if (
            $oldStock > $oldMinStock &&
            $newStock <= $newMinStock
        ) {
            $this->notifyLowStock($product);
        }

        return redirect()
            ->route('products.index')
            ->with('success', 'Product updated successfully!');
    }

    private function notifyLowStock(Product $product): void
    {
        
    
        if (!$product->shop_id || !$product->branch_id) {
            return;
        }

        $isMainBranch = Branch::where('id', $product->branch_id)
            ->where('shop_id', $product->shop_id)
            ->where('is_main', true)
            ->exists();

        $recipients = User::where('shop_id', $product->shop_id)
            ->where(function ($query) use ($product, $isMainBranch) {

                // Notify the Branch Admin of this branch
                $query->where(function ($q) use ($product) {
                    $q->where('role', 'branch_admin')
                        ->where('branch_id', $product->branch_id);
                });

                // Main Admin receives alerts only for Main Branch
                if ($isMainBranch) {
                    $query->orWhere(function ($q) use ($product) {
                        $q->where('role', 'main_admin')
                            ->whereNull('branch_id');
                    });
                }
            })
            ->get();

        if ($recipients->isEmpty()) {
            return;
        }

        Notification::send(
            $recipients,
            new SystemNotification(
                'Low Stock Alert',
                $product->product_name .
                ' stock is low. Current stock: ' .
                $product->stock_quantity .
                ', Minimum stock: ' .
                $product->min_stock,
                'low_stock',
                route('products.index'),
                [
                    'product_id' => $product->id,
                    'product_name' => $product->product_name,
                    'sku' => $product->sku,
                    'stock_quantity' => $product->stock_quantity,
                    'min_stock' => $product->min_stock,
                    'branch_id' => $product->branch_id,
                    'shop_id' => $product->shop_id,
                ]
            )
        );
    }

    private function generateUniqueBarcode(): string
    {
        do {
            $barcode = 'PRD-' . random_int(100000000000, 999999999999);

            $productExists = Product::where('barcode', $barcode)->exists();

            $variantExists = ProductVariant::where('barcode', $barcode)->exists();

        } while ($productExists || $variantExists);

        return $barcode;
    }

    public function destroy(Product $product)
    {
        $product->delete();

        return redirect()
            ->route('products.index')
            ->with('success', 'Product deleted successfully!');
    }
}
