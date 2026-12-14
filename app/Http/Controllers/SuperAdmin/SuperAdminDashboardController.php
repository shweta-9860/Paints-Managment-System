<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Shop;
use App\Models\Branch;
use App\Models\User;
use Illuminate\Http\Request;

class SuperAdminDashboardController extends Controller
{
    public function index(Request $request)
    {
        /*
        |--------------------------------------------------------------------------
        | Shop and Branch Dropdown Data
        |--------------------------------------------------------------------------
        */

        $shopsForFilter = Shop::orderBy('shop_name')
            ->get(['id', 'shop_name']);

        $selectedShopId = $request->query('shop_id');
        $selectedBranchId = $request->query('branch_id');

        $selectedShopId = is_numeric($selectedShopId)
            ? (int) $selectedShopId
            : null;

        $selectedBranchId = is_numeric($selectedBranchId)
            ? (int) $selectedBranchId
            : null;

        // Validate selected shop.
        $selectedShop = $selectedShopId
            ? Shop::find($selectedShopId)
            : null;

        if (!$selectedShop) {
            $selectedShopId = null;
            $selectedBranchId = null;
        }

        // Load only branches belonging to selected shop.
        $branchesForFilter = $selectedShop
            ? Branch::where('shop_id', $selectedShop->id)
                ->orderBy('branch_name')
                ->get(['id', 'shop_id', 'branch_name'])
            : collect();

        // Validate selected branch belongs to selected shop.
        $selectedBranch = null;

        if ($selectedShopId && $selectedBranchId) {
            $selectedBranch = Branch::where('shop_id', $selectedShopId)
                ->where('id', $selectedBranchId)
                ->first();
        }

        if (!$selectedBranch) {
            $selectedBranchId = null;
        }

        /*
        |--------------------------------------------------------------------------
        | Shop Statistics
        |--------------------------------------------------------------------------
        */

        $shopsQuery = Shop::query();

        if ($selectedShopId) {
            $shopsQuery->where('id', $selectedShopId);
        }

        $totalShops = (clone $shopsQuery)->count();

        $activeShops = (clone $shopsQuery)
            ->where('is_active', true)
            ->count();

        $inactiveShops = (clone $shopsQuery)
            ->where('is_active', false)
            ->count();

        /*
        |--------------------------------------------------------------------------
        | Branch Statistics
        |--------------------------------------------------------------------------
        */

        $branchesQuery = Branch::query();

        if ($selectedShopId) {
            $branchesQuery->where('shop_id', $selectedShopId);
        }

        if ($selectedBranchId) {
            $branchesQuery->where('id', $selectedBranchId);
        }

        $totalBranches = (clone $branchesQuery)->count();

        /*
        |--------------------------------------------------------------------------
        | Shop Admin Statistics
        |--------------------------------------------------------------------------
        */

        $adminsQuery = User::whereNotNull('shop_id')
            ->whereIn('role', ['main_admin', 'branch_admin']);

        if ($selectedShopId) {
            $adminsQuery->where('shop_id', $selectedShopId);
        }

        if ($selectedBranchId) {
            $adminsQuery->where('branch_id', $selectedBranchId);
        }

        $totalShopAdmins = $adminsQuery->count();

        /*
        |--------------------------------------------------------------------------
        | Shop / Branch Status Overview
        |--------------------------------------------------------------------------
        */

        if ($selectedShopId) {

            // Show branch status for selected shop.
            $statusQuery = Branch::where(
                'shop_id',
                $selectedShopId
            );

            if ($selectedBranchId) {
                $statusQuery->where('id', $selectedBranchId);
            }

            $statusActiveCount = (clone $statusQuery)
                ->where('is_active', true)
                ->count();

            $statusInactiveCount = (clone $statusQuery)
                ->where('is_active', false)
                ->count();

            $statusTitle = 'Branch Status Overview';
            $statusActiveLabel = 'Active Branches';
            $statusInactiveLabel = 'Inactive Branches';

        } else {

            // Overall dashboard: show shop status.
            $statusActiveCount = $activeShops;
            $statusInactiveCount = $inactiveShops;

            $statusTitle = 'Shop Status Overview';
            $statusActiveLabel = 'Active Shops';
            $statusInactiveLabel = 'Inactive Shops';
        }

        // Calculate status percentages using actual status counts.
        $statusTotal = $statusActiveCount + $statusInactiveCount;

        $statusActivePercentage = $statusTotal > 0
            ? round(($statusActiveCount / $statusTotal) * 100, 1)
            : 0;

        $statusInactivePercentage = $statusTotal > 0
            ? round(($statusInactiveCount / $statusTotal) * 100, 1)
            : 0;

        // Overall shop percentages for KPI cards.
        $activePercentage = $totalShops > 0
            ? round(($activeShops / $totalShops) * 100, 1)
            : 0;

        $inactivePercentage = $totalShops > 0
            ? round(($inactiveShops / $totalShops) * 100, 1)
            : 0;

        /*
        |--------------------------------------------------------------------------
        | Recently Registered Shops
        |--------------------------------------------------------------------------
        */

        $recentShopsQuery = Shop::withCount('branches');

        if ($selectedShopId) {
            $recentShopsQuery->where('id', $selectedShopId);
        }

        $recentShops = $recentShopsQuery
            ->latest()
            ->take(8)
            ->get();

        /*
        |--------------------------------------------------------------------------
        | Current Dashboard Selection
        |--------------------------------------------------------------------------
        */

        $filterTitle = 'All Shops';

        if ($selectedShop) {
            $filterTitle = $selectedShop->shop_name;
        }

        if ($selectedBranch) {
            $filterTitle .= ' - ' . $selectedBranch->branch_name;
        }

        /*
        |--------------------------------------------------------------------------
        | Return Dashboard
        |--------------------------------------------------------------------------
        */

        return view('superadmin.dashboard', compact(
            'totalShops',
            'activeShops',
            'inactiveShops',
            'totalBranches',
            'totalShopAdmins',
            'recentShops',

            'shopsForFilter',
            'branchesForFilter',

            'selectedShopId',
            'selectedBranchId',
            'selectedShop',
            'selectedBranch',

            'statusActiveCount',
            'statusInactiveCount',
            'statusActivePercentage',
            'statusInactivePercentage',
            'statusTitle',
            'statusActiveLabel',
            'statusInactiveLabel',

            'activePercentage',
            'inactivePercentage',
            'filterTitle'
        ));
    }
}
