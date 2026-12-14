<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerLedgerController extends Controller
{
    public function index(Request $request, Customer $customer)
    {
        $query = $customer->ledgerEntries()
            ->orderBy('entry_date')
            ->orderBy('id');

        if ($request->filled('from_date')) {
            $query->whereDate('entry_date', '>=', $request->from_date);
        }

        if ($request->filled('to_date')) {
            $query->whereDate('entry_date', '<=', $request->to_date);
        }

        $entries = $query->paginate(20)->withQueryString();

        $totalDebit = $customer->ledgerEntries()->sum('debit');
        $totalCredit = $customer->ledgerEntries()->sum('credit');

        $closingBalance = (float) $customer->opening_balance
            + (float) $totalDebit
            - (float) $totalCredit;

        return view('customers.ledger', compact(
            'customer',
            'entries',
            'totalDebit',
            'totalCredit',
            'closingBalance'
        ));
    }
}

