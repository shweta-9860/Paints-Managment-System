<?php

namespace App\Http\Controllers;

use App\Models\FinancialAccount;
use App\Models\POSBill;
use App\Models\POSPayment;
use App\Models\Expense;
use App\Models\CashbookEntry;
use Illuminate\Http\Request;

class AccountingController extends Controller
{
    public function index()
    {
        $today = now()->toDateString();
        $monthStart = now()->startOfMonth()->toDateString();

        // Financial Account Balances
        $totalCash = FinancialAccount::where('account_type', 'cash')
            ->where('is_active', true)
            ->sum('current_balance');

        $totalBank = FinancialAccount::where('account_type', 'bank')
            ->where('is_active', true)
            ->sum('current_balance');

        $totalUPI = FinancialAccount::where('account_type', 'upi')
            ->where('is_active', true)
            ->sum('current_balance');

        // Today's Completed Sales
        $todaySales = POSBill::where('status', 'completed')
            ->whereDate('bill_date', $today)
            ->sum('grand_total');

        // Today's Received Payments
        $todayCollections = POSPayment::whereHas('bill', function ($query) {
                $query->where('status', 'completed');
            })
            ->whereDate('paid_at', $today)
            ->sum('amount');

        // Today's Expenses
        $todayExpenses = Expense::whereDate('expense_date', $today)
            ->sum('amount');

        // Current Month Sales
        $monthlySales = POSBill::where('status', 'completed')
            ->whereBetween('bill_date', [$monthStart, $today])
            ->sum('grand_total');

        // Current Month Expenses
        $monthlyExpenses = Expense::whereBetween(
                'expense_date',
                [$monthStart, $today]
            )
            ->sum('amount');

        // Today's Manual Cashbook Entries
        $todayCashIn = CashbookEntry::whereDate('entry_date', $today)
            ->where('entry_type', 'credit')
            ->sum('amount');

        $todayCashOut = CashbookEntry::whereDate('entry_date', $today)
            ->where('entry_type', 'debit')
            ->sum('amount');

        // Active Accounts
        $accounts = FinancialAccount::where('is_active', true)
            ->orderBy('account_type')
            ->get();

        return view('accounting.dashboard', compact(
            'totalCash',
            'totalBank',
            'totalUPI',
            'todaySales',
            'todayCollections',
            'todayExpenses',
            'monthlySales',
            'monthlyExpenses',
            'todayCashIn',
            'todayCashOut',
            'accounts'
        ));
    }
}
