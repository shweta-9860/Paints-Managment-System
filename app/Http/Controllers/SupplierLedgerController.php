<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\Request;

class SupplierLedgerController extends Controller
{
    public function index(Request $request, Supplier $supplier)
    {
        $query = $supplier->ledgerEntries()
            ->orderBy('transaction_date')
            ->orderBy('id');

        // Date filter
        if ($request->filled('from')) {
            $query->whereDate('transaction_date', '>=', $request->from);
        }

        if ($request->filled('to')) {
            $query->whereDate('transaction_date', '<=', $request->to);
        }

        $transactions = $query->get();

        // Opening balance
        $openingBalance = (float) $supplier->opening_balance;

        if ($supplier->opening_balance_type === 'advance') {
            $openingBalance = -$openingBalance;
        }

        $balance = $openingBalance;

        $entries = collect();

        // Opening row
        $entries->push((object) [
            'transaction_date' => null,
            'transaction_type' => 'opening',
            'reference_no' => 'OPENING',
            'description' => 'Opening Balance',
            'debit' => max($openingBalance, 0),
            'credit' => max(-$openingBalance, 0),
            'balance' => $balance,
        ]);

        // Transactions
        foreach ($transactions as $transaction) {
            $balance += (float) $transaction->debit
                - (float) $transaction->credit;

            $transaction->balance = $balance;

            $entries->push($transaction);
        }

        $totalDebit = $entries->sum('debit');
        $totalCredit = $entries->sum('credit');

        $currentBalance = $balance;

        return view('suppliers.ledger', compact(
            'supplier',
            'entries',
            'totalDebit',
            'totalCredit',
            'currentBalance'
        ));
    }
}
