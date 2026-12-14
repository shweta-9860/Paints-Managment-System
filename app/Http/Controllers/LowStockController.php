<?php

namespace App\Http\Controllers;

use App\Models\Inventory;

class LowStockController extends Controller
{
    public function index()
    {
        $lowStocks = Inventory::with('product')
            ->whereColumn('quantity', '<=', 'minimum_stock')
            ->where('minimum_stock', '>', 0)
            ->orderBy('quantity')
            ->paginate(20);

        $totalLowStock = Inventory::whereColumn(
            'quantity',
            '<=',
            'minimum_stock'
        )->where('minimum_stock', '>', 0)->count();

        return view('low_stock.index', compact(
            'lowStocks',
            'totalLowStock'
        ));
    }
}
