<?php

namespace App\Http\Controllers;

use App\Models\POSBill;
use App\Models\Product;
use App\Models\Customer;
use App\Models\Inventory;
use App\Models\Expense;
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today();
        $weekStart = Carbon::today()->subDays(6);
        $weekEnd = Carbon::now();

        // Today's completed sales
        $todaySales = POSBill::query()
            ->where('status', 'completed')
            ->whereDate('completed_at', $today)
            ->sum('grand_total');

        // Today's expenses (current shop/branch only)
        $todayExpenses = Expense::query()
            ->whereDate('expense_date', $today)
            ->sum('amount');

        // Profit = Sales - Expenses only
        $todayProfit = (float) $todaySales - (float) $todayExpenses;

        // Master counts
        $totalProducts = Product::count();
        $totalCustomers = Customer::count();

        // Stock counts
        $lowStockItems = Inventory::query()
            ->where('quantity', '>', 0)
            ->whereColumn('quantity', '<=', 'minimum_stock')
            ->count();

        $outOfStockItems = Inventory::query()
            ->where('quantity', '<=', 0)
            ->count();

        $paintInventoryItems = Inventory::query()
            ->where('quantity', '>', 0)
            ->count();

        $totalStockAlerts = $lowStockItems + $outOfStockItems;

        // Last 7 days sales
        $weeklySales = POSBill::query()
            ->where('status', 'completed')
            ->whereBetween('completed_at', [$weekStart, $weekEnd])
            ->selectRaw('DATE(completed_at) as sale_day, SUM(grand_total) as total')
            ->groupBy('sale_day')
            ->pluck('total', 'sale_day');

        $weeklySalesLabels = [];
        $weeklySalesData = [];

        for ($i = 0; $i < 7; $i++) {
            $date = $weekStart->copy()->addDays($i);
            $key = $date->format('Y-m-d');

            $weeklySalesLabels[] = $date->format('D');
            $weeklySalesData[] = (float) ($weeklySales[$key] ?? 0);
        }

        // Latest 5 completed bills
        $recentSales = POSBill::query()
            ->with('customer')
            ->where('status', 'completed')
            ->orderByDesc('completed_at')
            ->limit(5)
            ->get();

        return view('dashboard', compact(
            'todaySales',
            'todayExpenses',
            'todayProfit',
            'totalProducts',
            'totalCustomers',
            'lowStockItems',
            'outOfStockItems',
            'paintInventoryItems',
            'totalStockAlerts',
            'weeklySalesLabels',
            'weeklySalesData',
            'recentSales'
        ));
    }
}
