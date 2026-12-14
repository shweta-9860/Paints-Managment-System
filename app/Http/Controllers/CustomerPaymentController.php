<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\CustomerPayment;
use App\Models\CustomerLedgerEntry;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
class CustomerPaymentController extends Controller
{
    public function create(Customer $customer)
    {
        return view('customers.payments.create', compact('customer'));
    }

    public function store(Request $request, Customer $customer)
    {
        $validated = $request->validate([
            'payment_date' => 'required|date',
            'payment_method' => 'required|in:cash,upi,bank,card,cheque',
            'amount' => 'required|numeric|min:0.01',
            'transaction_reference' => 'nullable|string|max:255',
            'notes' => 'nullable|string|max:1000',
        ]);

        DB::transaction(function () use ($validated, $customer) {

            // Generate receipt number
            $receiptNumber = 'REC-' . date('Ymd') . '-' . strtoupper(uniqid());

            // Save payment
            $payment = CustomerPayment::create([
                'customer_id' => $customer->id,
                'receipt_number' => $receiptNumber,
                'payment_date' => $validated['payment_date'],
                'payment_method' => $validated['payment_method'],
                'amount' => $validated['amount'],
                'transaction_reference' => $validated['transaction_reference'] ?? null,
                'notes' => $validated['notes'] ?? null,
                'status' => 'posted',
            ]);

            // Calculate current ledger balance
            $totalDebit = $customer->ledgerEntries()->sum('debit');
            $totalCredit = $customer->ledgerEntries()->sum('credit');

            $currentBalance = (float) $customer->opening_balance
                + (float) $totalDebit
                - (float) $totalCredit;

            // Create ledger entry
            CustomerLedgerEntry::create([
                'customer_id' => $customer->id,
                'entry_type' => 'payment',
                'reference_type' => CustomerPayment::class,
                'reference_id' => $payment->id,
                'entry_number' => $receiptNumber,
                'entry_date' => $validated['payment_date'],
                'description' => 'Payment Received - ' . $receiptNumber,
                'debit' => 0,
                'credit' => $validated['amount'],
                'balance' => $currentBalance - (float) $validated['amount'],
            ]);
        });

        return redirect()
            ->route('customers.ledger', $customer->id)
            ->with('success', 'Payment collected successfully!');
    }
    public function receipt(CustomerPayment $payment)
{
    $payment->load('customer');

    $pdf = Pdf::loadView(
        'customers.payments.receipt',
        compact('payment')
    );

    return $pdf->stream(
        $payment->receipt_number . '.pdf'
    );
}
}
