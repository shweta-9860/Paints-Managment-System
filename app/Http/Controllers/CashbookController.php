<?php

namespace App\Http\Controllers;

use App\Models\CashbookEntry;
use App\Models\FinancialAccount;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CashbookController extends Controller
{
    /**
     * Display daily cashbook.
     */
    public function index(Request $request)
    {
        // Validate selected date
        $request->validate([
            'date' => 'nullable|date_format:Y-m-d',
        ]);

        $date = $request->input('date', now()->toDateString());

        // Get transactions for selected date
        $entries = CashbookEntry::with([
                'financialAccount',
                'createdBy'
            ])
            ->whereDate('entry_date', $date)
            ->orderByDesc('id')
            ->get();

        // Get active financial accounts
        // BelongsToBranch automatically applies shop/branch isolation
        $accounts = FinancialAccount::where('is_active', true)
            ->orderBy('account_type')
            ->orderBy('account_name')
            ->get();

        // Calculate today's total credit
        $cashIn = $entries
            ->where('entry_type', 'credit')
            ->sum('amount');

        // Calculate today's total debit
        $cashOut = $entries
            ->where('entry_type', 'debit')
            ->sum('amount');

        // Get opening balance of active financial accounts
        $accountOpeningBalance = FinancialAccount::where('is_active', true)
            ->sum('opening_balance');

        // Calculate all previous credits
        $previousCashIn = CashbookEntry::whereDate('entry_date', '<', $date)
            ->where('entry_type', 'credit')
            ->sum('amount');

        // Calculate all previous debits
        $previousCashOut = CashbookEntry::whereDate('entry_date', '<', $date)
            ->where('entry_type', 'debit')
            ->sum('amount');

        // Calculate opening balance
        $openingBalance = $accountOpeningBalance
            + $previousCashIn
            - $previousCashOut;

        // Calculate closing balance
        $closingBalance = $openingBalance
            + $cashIn
            - $cashOut;

        return view('accounting.cashbook.index', compact(
            'date',
            'entries',
            'accounts',
            'openingBalance',
            'cashIn',
            'cashOut',
            'closingBalance'
        ));
    }

    /**
     * Store a new cashbook transaction.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([

            'financial_account_id' => [
                'nullable',
                'integer',
            ],

            'entry_date' => [
                'required',
                'date_format:Y-m-d',
            ],

            'entry_type' => [
                'required',
                Rule::in(['credit', 'debit']),
            ],

            'transaction_type' => [
                'required',
                Rule::in([
                    'opening_balance',
                    'sales',
                    'expense',
                    'purchase',
                    'customer_payment',
                    'supplier_payment',
                    'deposit',
                    'withdrawal',
                    'transfer',
                    'adjustment',
                    'other',
                ]),
            ],

            'amount' => [
                'required',
                'numeric',
                'gt:0',
            ],

            'payment_method' => [
                'nullable',
                Rule::in([
                    'cash',
                    'upi',
                    'card',
                    'bank_transfer',
                    'credit',
                ]),
            ],

            'reference_number' => [
                'nullable',
                'string',
                'max:100',
            ],

            'description' => [
                'nullable',
                'string',
                'max:1000',
            ],
        ]);

        // Validate selected financial account
        // The model's branch scope prevents cross-branch account selection.
        if (!empty($validated['financial_account_id'])) {

            $accountExists = FinancialAccount::whereKey(
                    $validated['financial_account_id']
                )
                ->where('is_active', true)
                ->exists();

            if (!$accountExists) {
                return back()
                    ->withErrors([
                        'financial_account_id' =>
                            'Please select a valid active financial account.',
                    ])
                    ->withInput();
            }
        }

        // Set logged-in user
        $validated['created_by'] = auth()->id();

        // Create cashbook entry
        // BelongsToBranch automatically assigns shop_id and branch_id.
        CashbookEntry::create($validated);

        return redirect()
            ->route('accounting.cashbook.index', [
                'date' => $validated['entry_date'],
            ])
            ->with(
                'success',
                'Cashbook entry added successfully.'
            );
    }
}
