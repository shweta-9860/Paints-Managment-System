<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\ExpenseCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ExpenseController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | PAYMENT MODES
    |--------------------------------------------------------------------------
    */

    private function paymentModes(): array
    {
        return [
            'cash' => 'Cash',
            'upi' => 'UPI',
            'bank_transfer' => 'Bank Transfer',
            'card' => 'Card',
            'cheque' => 'Cheque',
            'other' => 'Other',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | EXPENSE LIST
    |--------------------------------------------------------------------------
    */

    public function index(Request $request)
    {
        $query = Expense::with([
            'category',
            'createdBy',
            'recurringExpense',
        ]);

        // Search
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('payment_reference', 'like', "%{$search}%")
                    ->orWhere('notes', 'like', "%{$search}%");
            });
        }

        // Category filter
        if ($request->filled('category_id')) {
            $query->where(
                'expense_category_id',
                $request->category_id
            );
        }

        // Payment mode filter
        if ($request->filled('payment_mode')) {
            $query->where(
                'payment_mode',
                $request->payment_mode
            );
        }

        // Date filters
        if ($request->filled('from_date')) {
            $query->whereDate(
                'expense_date',
                '>=',
                $request->from_date
            );
        }

        if ($request->filled('to_date')) {
            $query->whereDate(
                'expense_date',
                '<=',
                $request->to_date
            );
        }

        // Filtered totals
        $totalExpenses = (clone $query)->sum('amount');

        $totalRecords = (clone $query)->count();

        $expenses = $query
            ->latest('expense_date')
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        // Dashboard statistics
        $todayExpenses = Expense::whereDate(
            'expense_date',
            today()
        )->sum('amount');

        $monthlyExpenses = Expense::whereMonth(
            'expense_date',
            now()->month
        )->whereYear(
            'expense_date',
            now()->year
        )->sum('amount');

        $categories = ExpenseCategory::where(
            'is_active',
            true
        )->orderBy('name')->get();

        $paymentModes = $this->paymentModes();

        return view('expenses.index', compact(
            'expenses',
            'categories',
            'paymentModes',
            'totalExpenses',
            'totalRecords',
            'todayExpenses',
            'monthlyExpenses'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | CREATE EXPENSE FORM
    |--------------------------------------------------------------------------
    */

    public function create()
    {
        $categories = ExpenseCategory::where(
            'is_active',
            true
        )->orderBy('name')->get();

        $paymentModes = $this->paymentModes();

        return view('expenses.create', compact(
            'categories',
            'paymentModes'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | STORE EXPENSE
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        $validated = $request->validate([
            'expense_category_id' => [
                'required',
                'integer',
                Rule::exists('expense_categories', 'id')
                    ->where('is_active', true),
            ],

            'title' => 'required|string|max:150',

            'amount' => 'required|numeric|min:0.01|max:999999999999.99',

            'payment_mode' => [
                'required',
                Rule::in(array_keys($this->paymentModes())),
            ],

            'payment_reference' => 'nullable|string|max:100',

            'expense_date' => 'required|date',

            'attachment' => [
                'nullable',
                'file',
                'mimes:jpg,jpeg,png,webp,pdf',
                'max:5120',
            ],

            'notes' => 'nullable|string|max:2000',
        ]);

        if ($request->hasFile('attachment')) {
            $validated['attachment'] = $request->file(
                'attachment'
            )->store('expenses/attachments', 'local');
        }

        $validated['created_by'] = auth()->id();

        // shop_id and branch_id are automatically assigned
        // by the BelongsToBranch model trait.
        Expense::create($validated);

        return redirect()
            ->route('expenses.index')
            ->with('success', 'Expense added successfully.');
    }

    /*
    |--------------------------------------------------------------------------
    | SHOW EXPENSE
    |--------------------------------------------------------------------------
    */

    public function show(Expense $expense)
    {
        $expense->load([
            'category',
            'createdBy',
            'recurringExpense',
        ]);

        return view('expenses.show', compact('expense'));
    }

    /*
    |--------------------------------------------------------------------------
    | EDIT EXPENSE
    |--------------------------------------------------------------------------
    */

    public function edit(Expense $expense)
    {
        $categories = ExpenseCategory::where(
            'is_active',
            true
        )->orderBy('name')->get();

        $paymentModes = $this->paymentModes();

        return view('expenses.edit', compact(
            'expense',
            'categories',
            'paymentModes'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | UPDATE EXPENSE
    |--------------------------------------------------------------------------
    */

    public function update(Request $request, Expense $expense)
    {
        $validated = $request->validate([
            'expense_category_id' => [
                'required',
                'integer',
                Rule::exists('expense_categories', 'id')
                    ->where('is_active', true),
            ],

            'title' => 'required|string|max:150',

            'amount' => 'required|numeric|min:0.01|max:999999999999.99',

            'payment_mode' => [
                'required',
                Rule::in(array_keys($this->paymentModes())),
            ],

            'payment_reference' => 'nullable|string|max:100',

            'expense_date' => 'required|date',

            'attachment' => [
                'nullable',
                'file',
                'mimes:jpg,jpeg,png,webp,pdf',
                'max:5120',
            ],

            'notes' => 'nullable|string|max:2000',

            'remove_attachment' => 'nullable|boolean',
        ]);

        $oldAttachment = $expense->attachment;
        $newAttachment = null;

        if ($request->hasFile('attachment')) {
            $newAttachment = $request->file(
                'attachment'
            )->store('expenses/attachments', 'local');

            $validated['attachment'] = $newAttachment;
        } elseif ($request->boolean('remove_attachment')) {
            $validated['attachment'] = null;
        } else {
            unset($validated['attachment']);
        }

        unset($validated['remove_attachment']);

        $expense->update($validated);

        // Delete old file only after successful database update.
        if (
            $oldAttachment &&
            $oldAttachment !== $expense->attachment
        ) {
            Storage::disk('local')->delete($oldAttachment);
        }

        return redirect()
            ->route('expenses.index')
            ->with('success', 'Expense updated successfully.');
    }

    /*
    |--------------------------------------------------------------------------
    | DELETE EXPENSE
    |--------------------------------------------------------------------------
    */

    public function destroy(Expense $expense)
    {
        $attachment = $expense->attachment;

        $expense->delete();

        if ($attachment) {
            Storage::disk('local')->delete($attachment);
        }

        return redirect()
            ->route('expenses.index')
            ->with('success', 'Expense deleted successfully.');
    }
}
