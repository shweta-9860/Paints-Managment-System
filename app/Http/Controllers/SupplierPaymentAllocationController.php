<?php

namespace App\Http\Controllers;

use App\Models\SupplierPayment;
use App\Models\PurchaseInvoice;
use App\Models\SupplierPaymentAllocation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SupplierPaymentAllocationController extends Controller
{
    public function create(SupplierPayment $payment)
    {
        $payment->load('supplier');

        $invoices = PurchaseInvoice::where('supplier_id', $payment->supplier_id)
            ->withSum('allocations', 'allocated_amount')
            ->orderBy('invoice_date')
            ->get();

        foreach ($invoices as $invoice) {
            $invoice->allocated_amount =
                (float) $invoice->allocations_sum_allocated_amount;

            $invoice->outstanding_amount = max(
                0,
                (float) $invoice->total_amount - $invoice->allocated_amount
            );

            $invoice->payment_allocated = (float) $payment->allocations()
                ->where('purchase_invoice_id', $invoice->id)
                ->sum('allocated_amount');
        }

        $paymentAllocated = (float) $payment->allocations()->sum('allocated_amount');

        $availableAmount = max(
            0,
            (float) $payment->amount - $paymentAllocated
        );

        return view('supplier-payments.allocate', compact(
            'payment',
            'invoices',
            'paymentAllocated',
            'availableAmount'
        ));
    }

    public function store(Request $request, SupplierPayment $payment)
    {
        $request->validate([
            'allocations' => 'required|array',
            'allocations.*' => 'nullable|numeric|min:0',
        ]);

        DB::transaction(function () use ($request, $payment) {

            $payment = SupplierPayment::whereKey($payment->id)
                ->lockForUpdate()
                ->firstOrFail();

            $submitted = $request->input('allocations', []);
            $totalRequested = array_sum(array_map(
                fn($amount) => (float) ($amount ?? 0),
                $submitted
            ));

            if ($totalRequested > (float) $payment->amount) {
                throw ValidationException::withMessages([
                    'allocations' => 'Allocation cannot exceed payment amount.',
                ]);
            }

            foreach ($submitted as $invoiceId => $amount) {
                $amount = (float) ($amount ?? 0);

                $invoice = PurchaseInvoice::whereKey($invoiceId)
                    ->where('supplier_id', $payment->supplier_id)
                    ->lockForUpdate()
                    ->first();

                if (!$invoice) {
                    throw ValidationException::withMessages([
                        'allocations' => 'Invalid invoice selected.',
                    ]);
                }

                $otherAllocated = (float) $invoice->allocations()
                    ->where('supplier_payment_id', '!=', $payment->id)
                    ->sum('allocated_amount');

                $invoiceAvailable = max(
                    0,
                    (float) $invoice->total_amount - $otherAllocated
                );

                if ($amount > $invoiceAvailable) {
                    throw ValidationException::withMessages([
                        'allocations' => "Invoice {$invoice->invoice_number} allocation exceeds outstanding amount.",
                    ]);
                }

                if ($amount > 0) {
                    SupplierPaymentAllocation::updateOrCreate(
                        [
                            'supplier_payment_id' => $payment->id,
                            'purchase_invoice_id' => $invoice->id,
                        ],
                        ['allocated_amount' => $amount]
                    );
                } else {
                    SupplierPaymentAllocation::where('supplier_payment_id', $payment->id)
                        ->where('purchase_invoice_id', $invoice->id)
                        ->delete();
                }

                $invoiceAllocated = (float) $invoice->allocations()->sum('allocated_amount');

                $invoice->status = $invoiceAllocated >= (float) $invoice->total_amount
                    ? 'paid'
                    : ($invoiceAllocated > 0 ? 'partial' : 'unpaid');

                $invoice->save();
            }
        });

        return redirect()
            ->route('supplier-payments.index')
            ->with('success', 'Payment allocated successfully.');
    }
}
