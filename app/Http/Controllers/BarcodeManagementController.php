<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Http\Request;

class BarcodeManagementController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $products = Product::query()
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('product_name', 'like', "%{$search}%")
                      ->orWhere('sku', 'like', "%{$search}%")
                      ->orWhere('barcode', 'like', "%{$search}%");
                });
            })
            ->whereNotNull('barcode')
            ->where('barcode', '!=', '')
            ->orderBy('product_name')
            ->get();

        $variants = ProductVariant::query()
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('variant_name', 'like', "%{$search}%")
                      ->orWhere('sku', 'like', "%{$search}%")
                      ->orWhere('barcode', 'like', "%{$search}%")
                      ->orWhereHas('product', function ($productQuery) use ($search) {
                          $productQuery->where('product_name', 'like', "%{$search}%");
                      });
                });
            })
            ->whereNotNull('barcode')
            ->where('barcode', '!=', '')
            ->with('product')
            ->orderBy('variant_name')
            ->get();

        return view('barcodes.index', compact(
            'products',
            'variants',
            'search'
        ));
    }
}
