<?php

namespace App\Http\Controllers;

use App\Models\Inventory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StockValuationController extends Controller
{
    public function index(Request $request)
    {
        $query = Inventory::with('product')
            ->where('quantity', '>', 0);

        // Product Search
        if ($request->filled('search')) {
            $search = $request->search;

            $query->whereHas('product', function ($q) use ($search) {
                $q->where('product_name', 'like', "%{$search}%");
            });
        }

        // Valuation Method
        $method = $request->get('method', 'average');

        $inventories = $query
            ->orderBy('quantity', 'desc')
            ->paginate(20)
            ->withQueryString();

        // Current Page Values
        $inventories->getCollection()->transform(function ($inventory) use ($method) {

            $unitCost = $method === 'last'
                ? (float) $inventory->last_purchase_price
                : (float) $inventory->average_cost;

            $inventory->valuation_unit_cost = $unitCost;
            $inventory->valuation_total = (float) $inventory->quantity * $unitCost;

            return $inventory;
        });

        // Overall Inventory Statistics
        $totalProducts = Inventory::where('quantity', '>', 0)->count();

        $totalQuantity = Inventory::where('quantity', '>', 0)
            ->sum('quantity');

        $totalAverageValue = Inventory::where('quantity', '>', 0)
            ->selectRaw('SUM(quantity * average_cost) as total')
            ->value('total') ?? 0;

        $totalLastPurchaseValue = Inventory::where('quantity', '>', 0)
            ->selectRaw('SUM(quantity * last_purchase_price) as total')
            ->value('total') ?? 0;

        $totalValuation = $method === 'last'
            ? $totalLastPurchaseValue
            : $totalAverageValue;

        return view('stock_valuation.index', compact(
            'inventories',
            'totalProducts',
            'totalQuantity',
            'totalAverageValue',
            'totalLastPurchaseValue',
            'totalValuation',
            'method'
        ));
    }
}
