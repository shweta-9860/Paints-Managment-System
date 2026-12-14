<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use App\Models\SupplierPayment;
use App\Models\SupplierLedger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SupplierPaymentController extends Controller
{
    public function index()
    {
        $payments = SupplierPayment::with('supplier')
            ->latest('payment_date')
            ->latest('id')
            ->paginate(15);

        $totalPayments = SupplierPayment::sum('amount');

        return view('supplier-payments.index', compact(
            'payments',
            'totalPayments'
        ));
    }

    public function create()
    {
        $suppliers = Supplier::where('is_active', true)
            ->orderBy('supplier_name')
            ->get();

        return view('supplier-payments.create', compact('suppliers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'supplier_id' => 'required|exists:suppliers,id',
            'payment_date' => 'required|date',
            'payment_mode' => 'required|in:cash,bank,upi,cheque',
            'reference_no' => 'nullable|string|max:100',
            'amount' => 'required|numeric|min:0.01',
            'notes' => 'nullable|string|max:1000',
        ]);

        DB::transaction(function () use ($validated) {

            $paymentNumber = 'SP-' . now()->format('YmdHis')
                . '-' . random_int(100, 999);

            $payment = SupplierPayment::create([
                ...$validated,
                'payment_number' => $paymentNumber,
            ]);

            // Supplier Ledger Credit entry
            SupplierLedger::create([
                'supplier_id' => $payment->supplier_id,
                'transaction_date' => $payment->payment_date,
                'transaction_type' => 'payment',
                'reference_no' => $payment->payment_number,
                'description' => 'Supplier Payment - '
                    . strtoupper($payment->payment_mode),
                'debit' => 0,
                'credit' => $payment->amount,
                'balance' => 0,
            ]);
        });

        return redirect()
            ->route('supplier-payments.index')
            ->with('success', 'Supplier payment recorded successfully.');
    }
}
