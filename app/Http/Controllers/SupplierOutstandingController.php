<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\Request;

class SupplierOutstandingController extends Controller
{
    public function index(Request $request)
    {
        $query = Supplier::with('ledgerEntries')
            ->orderBy('supplier_name');

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('supplier_name', 'like', "%{$search}%")
                  ->orWhere('supplier_code', 'like', "%{$search}%");
            });
        }

        $suppliers = $query->get()->map(function ($supplier) {

            $opening = (float) $supplier->opening_balance;

            if ($supplier->opening_balance_type === 'advance') {
                $opening = -$opening;
            }

            $debit = (float) $supplier->ledgerEntries->sum('debit');
            $credit = (float) $supplier->ledgerEntries->sum('credit');

            $supplier->total_debit = $debit;
            $supplier->total_credit = $credit;

            $supplier->outstanding = $opening + $debit - $credit;

            return $supplier;
        });

        $totalPayable = $suppliers
            ->where('outstanding', '>', 0)
            ->sum('outstanding');

        $totalAdvance = abs(
            $suppliers->where('outstanding', '<', 0)
                ->sum('outstanding')
        );

        return view('suppliers.outstanding', compact(
            'suppliers',
            'totalPayable',
            'totalAdvance'
        ));
    }
}
