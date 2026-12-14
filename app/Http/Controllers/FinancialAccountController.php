<?php

namespace App\Http\Controllers;

use App\Models\FinancialAccount;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class FinancialAccountController extends Controller
{
    public function index()
    {
        $accounts = FinancialAccount::latest()->paginate(10);

        return view('accounting.accounts.index', compact('accounts'));
    }

    public function create()
    {
        return view('accounting.accounts.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'account_name' => 'required|string|max:100',
            'account_type' => [
                'required',
                Rule::in(['cash', 'bank', 'upi']),
            ],
            'account_number' => 'nullable|string|max:50',
            'bank_name' => 'nullable|string|max:100',
            'upi_id' => 'nullable|string|max:100',
            'opening_balance' => 'required|numeric|min:0',
            'notes' => 'nullable|string',
        ]);

        $validated['current_balance'] = $validated['opening_balance'];
        $validated['is_active'] = true;
        $validated['created_by'] = auth()->id();

        FinancialAccount::create($validated);

        return redirect()
            ->route('accounting.accounts.index')
            ->with('success', 'Financial account created successfully.');
    }

    public function edit(FinancialAccount $account)
    {
        return view('accounting.accounts.edit', compact('account'));
    }

    public function update(Request $request, FinancialAccount $account)
    {
        $validated = $request->validate([
            'account_name' => 'required|string|max:100',
            'account_type' => [
                'required',
                Rule::in(['cash', 'bank', 'upi']),
            ],
            'account_number' => 'nullable|string|max:50',
            'bank_name' => 'nullable|string|max:100',
            'upi_id' => 'nullable|string|max:100',
            'opening_balance' => 'required|numeric|min:0',
            'notes' => 'nullable|string',
        ]);

        $account->update($validated);

        return redirect()
            ->route('accounting.accounts.index')
            ->with('success', 'Financial account updated successfully.');
    }

    public function destroy(FinancialAccount $account)
    {
        $account->update([
            'is_active' => false,
        ]);

        return redirect()
            ->route('accounting.accounts.index')
            ->with('success', 'Financial account deactivated successfully.');
    }
    public function delete(FinancialAccount $account)
{
    if ($account->cashbookEntries()->exists()) {
        return redirect()
            ->route('accounting.accounts.index')
            ->with('error', 'This account has cashbook transactions. Deletion is not allowed.');
    }

    $account->delete();

    return redirect()
        ->route('accounting.accounts.index')
        ->with('success', 'Financial account permanently deleted.');
}
}
