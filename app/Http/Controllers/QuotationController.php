<?php

namespace App\Http\Controllers;

use App\Models\Quotation;
use App\Models\QuotationItem;
use App\Models\Customer;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\URL;
use Barryvdh\DomPDF\Facade\Pdf;

class QuotationController extends Controller
{
    /**
     * Display quotation listing.
     */
    public function index(Request $request)
    {
        $this->updateExpiredQuotations();

        $query = Quotation::with(['customer', 'creator'])
            ->latest('id');

        if ($request->filled('search')) {
            $search = trim($request->search);

            $query->where(function ($q) use ($search) {
                $q->where('quotation_number', 'like', "%{$search}%")
                    ->orWhereHas('customer', function ($customerQuery) use ($search) {
                        $customerQuery->where('name', 'like', "%{$search}%");
                    });
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $quotations = $query->paginate(15)->withQueryString();

        return view('quotations.index', compact('quotations'));
    }

    /**
     * Show quotation creation form.
     */
    public function create()
    {
        $customers = Customer::orderBy('name')->get();
        $products = Product::orderBy('product_name')->get();

        return view('quotations.create', compact('customers', 'products'));
    }

    /**
     * Store a new quotation.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => [
                'nullable',
                Rule::exists('customers', 'id'),
            ],
            'quotation_date' => ['required', 'date'],
            'valid_until' => ['required', 'date', 'after_or_equal:quotation_date'],
            'discount_type_value' => ['nullable', 'numeric', 'min:0'],
            'terms_conditions' => ['nullable', 'string'],
            'notes' => ['nullable', 'string'],

            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => [
                'nullable',
                Rule::exists('products', 'id'),
            ],
            'items.*.product_name' => ['nullable', 'string', 'max:255'],
            'items.*.quantity' => ['required', 'numeric', 'gt:0'],
            'items.*.rate' => ['required', 'numeric', 'min:0'],
            'items.*.discount_amount' => ['nullable', 'numeric', 'min:0'],
            'items.*.gst_rate' => ['nullable', 'numeric', 'min:0', 'max:100'],
        ]);

        $quotation = DB::transaction(function () use ($validated) {

            $quotationNumber = $this->generateQuotationNumber();

            $quotation = Quotation::create([
                'quotation_number' => $quotationNumber,
                'customer_id' => $validated['customer_id'] ?? null,
                'quotation_date' => $validated['quotation_date'],
                'valid_until' => $validated['valid_until'],
                'status' => 'draft',
                'discount_type_value' => $validated['discount_type_value'] ?? 0,
                'discount_amount' => 0,
                'subtotal' => 0,
                'taxable_amount' => 0,
                'cgst_amount' => 0,
                'sgst_amount' => 0,
                'igst_amount' => 0,
                'grand_total' => 0,
                'terms_conditions' => $validated['terms_conditions'] ?? null,
                'notes' => $validated['notes'] ?? null,
                'created_by' => auth()->id(),
            ]);

            $this->saveQuotationItems($quotation, $validated['items']);

            return $quotation;
        });

        return redirect()
            ->route('quotations.show', $quotation->id)
            ->with('success', 'Quotation created successfully.');
    }

    /**
     * Show quotation details with a secure public sharing link.
     */
    public function show(Quotation $quotation)
    {
        $quotation->load([
            'customer',
            'items.product',
            'creator'
        ]);

        $quotationUrl = URL::temporarySignedRoute(
            'quotations.public',
            now()->addDays(30),
            ['quotation' => $quotation->id]
        );

        $isPublicShare = false;
        $isPdf = false;

        return view('quotations.show', compact(
            'quotation',
            'quotationUrl',
            'isPublicShare',
            'isPdf'
        ));
    }

    /**
     * Display quotation through a secure public sharing link.
     */
    public function publicShow(Quotation $quotation)
    {
        $quotation->load([
            'customer',
            'items.product',
            'creator'
        ]);

        $quotationUrl = null;
        $isPublicShare = true;
        $isPdf = false;

        return view('quotations.show', compact(
            'quotation',
            'quotationUrl',
            'isPublicShare',
            'isPdf'
        ));
    }

    /**
     * Generate quotation PDF for WhatsApp sharing.
     */
    public function whatsappPdf(Quotation $quotation)
    {
        $quotation->load([
            'customer',
            'items.product',
            'creator'
        ]);

        $isPublicShare = false;
        $isPdf = true;
        $quotationUrl = null;

        $pdf = Pdf::loadView('quotations.show', compact(
            'quotation',
            'quotationUrl',
            'isPublicShare',
            'isPdf'
        ));

        $pdf->setPaper('A4', 'portrait');

        $fileName = 'Quotation-' . $quotation->quotation_number . '.pdf';

        return $pdf->download($fileName);
    }

    /**
     * Show quotation edit form.
     */
    public function edit(Quotation $quotation)
    {
        if ($quotation->status === 'accepted') {
            return redirect()
                ->route('quotations.show', $quotation->id)
                ->with('error', 'Accepted quotations cannot be edited.');
        }

        $customers = Customer::orderBy('name')->get();
        $products = Product::orderBy('product_name')->get();

        $quotation->load('items');

        return view('quotations.edit', compact(
            'quotation',
            'customers',
            'products'
        ));
    }

    /**
     * Update quotation.
     */
    public function update(Request $request, Quotation $quotation)
    {
        if ($quotation->status === 'accepted') {
            return back()->with('error', 'Accepted quotations cannot be edited.');
        }

        $validated = $request->validate([
            'customer_id' => [
                'nullable',
                Rule::exists('customers', 'id'),
            ],
            'quotation_date' => ['required', 'date'],
            'valid_until' => ['required', 'date', 'after_or_equal:quotation_date'],
            'discount_type_value' => ['nullable', 'numeric', 'min:0'],
            'terms_conditions' => ['nullable', 'string'],
            'notes' => ['nullable', 'string'],

            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => [
                'nullable',
                Rule::exists('products', 'id'),
            ],
            'items.*.product_name' => ['nullable', 'string', 'max:255'],
            'items.*.quantity' => ['required', 'numeric', 'gt:0'],
            'items.*.rate' => ['required', 'numeric', 'min:0'],
            'items.*.discount_amount' => ['nullable', 'numeric', 'min:0'],
            'items.*.gst_rate' => ['nullable', 'numeric', 'min:0', 'max:100'],
        ]);

        DB::transaction(function () use ($quotation, $validated) {

            $quotation->update([
                'customer_id' => $validated['customer_id'] ?? null,
                'quotation_date' => $validated['quotation_date'],
                'valid_until' => $validated['valid_until'],
                'discount_type_value' => $validated['discount_type_value'] ?? 0,
                'terms_conditions' => $validated['terms_conditions'] ?? null,
                'notes' => $validated['notes'] ?? null,
            ]);

            $quotation->items()->delete();

            $this->saveQuotationItems($quotation, $validated['items']);
        });

        return redirect()
            ->route('quotations.show', $quotation->id)
            ->with('success', 'Quotation updated successfully.');
    }

    /**
     * Update quotation status.
     */
    public function updateStatus(Request $request, Quotation $quotation)
    {
        $validated = $request->validate([
            'status' => [
                'required',
                Rule::in(['draft', 'sent', 'accepted', 'expired']),
            ],
        ]);

        if ($quotation->status === 'accepted' && $validated['status'] !== 'accepted') {
            return back()->with('error', 'Accepted quotation status cannot be changed.');
        }

        if (
            $validated['status'] === 'accepted' &&
            $quotation->valid_until->lt(today())
        ) {
            return back()->with('error', 'Expired quotation cannot be accepted.');
        }

        $quotation->update([
            'status' => $validated['status'],
        ]);

        return back()->with('success', 'Quotation status updated successfully.');
    }

    /**
     * Delete quotation.
     */
    public function destroy(Quotation $quotation)
    {
        if ($quotation->status === 'accepted' || $quotation->pos_bill_id) {
            return back()->with(
                'error',
                'Accepted or converted quotations cannot be deleted.'
            );
        }

        $quotation->delete();

        return redirect()
            ->route('quotations.index')
            ->with('success', 'Quotation deleted successfully.');
    }

    /**
     * Save quotation items and calculate totals.
     */
    private function saveQuotationItems(Quotation $quotation, array $items): void
    {
        $subtotal = 0;
        $totalLineDiscount = 0;
        $taxableTotal = 0;
        $cgstTotal = 0;
        $sgstTotal = 0;
        $igstTotal = 0;

        $preparedItems = [];

        foreach ($items as $item) {
            $product = null;

            if (!empty($item['product_id'])) {
                $product = Product::findOrFail($item['product_id']);
            }

            $productName = $product
                ? $product->product_name
                : ($item['product_name'] ?? 'Custom Item');

            $sku = $product?->sku;
            $unit = $product?->unit;

            $quantity = (float) $item['quantity'];
            $rate = (float) $item['rate'];
            $gstRate = (float) ($item['gst_rate'] ?? $product?->gst_rate ?? 0);

            $grossAmount = $quantity * $rate;

            $lineDiscount = min(
                $grossAmount,
                (float) ($item['discount_amount'] ?? 0)
            );

            $lineTaxable = $grossAmount - $lineDiscount;

            // GST is currently split equally into CGST and SGST.
            $gstAmount = $lineTaxable * $gstRate / 100;
            $cgst = $gstAmount / 2;
            $sgst = $gstAmount / 2;

            $lineTotal = $lineTaxable + $gstAmount;

            $preparedItems[] = [
                'product_id' => $product?->id,
                'product_name' => $productName,
                'sku' => $sku,
                'unit' => $unit,
                'quantity' => $quantity,
                'rate' => $rate,
                'discount_type_value' => $lineDiscount,
                'discount_amount' => $lineDiscount,
                'taxable_amount' => $lineTaxable,
                'gst_rate' => $gstRate,
                'cgst_amount' => $cgst,
                'sgst_amount' => $sgst,
                'igst_amount' => 0,
                'total_amount' => $lineTotal,
            ];

            $subtotal += $grossAmount;
            $totalLineDiscount += $lineDiscount;
            $taxableTotal += $lineTaxable;
            $cgstTotal += $cgst;
            $sgstTotal += $sgst;
        }

        $headerDiscount = min(
            $taxableTotal,
            (float) ($quotation->discount_type_value ?? 0)
        );

        // Allocate header discount proportionally and recalculate GST.
        $finalTaxable = 0;
        $finalCgst = 0;
        $finalSgst = 0;
        $finalGrandTotal = 0;

        foreach ($preparedItems as $preparedItem) {
            $share = $taxableTotal > 0
                ? ($preparedItem['taxable_amount'] / $taxableTotal)
                : 0;

            $allocatedDiscount = $headerDiscount * $share;
            $itemTaxable = $preparedItem['taxable_amount'] - $allocatedDiscount;

            $gstAmount = $itemTaxable * $preparedItem['gst_rate'] / 100;
            $cgst = $gstAmount / 2;
            $sgst = $gstAmount / 2;

            $itemTotal = $itemTaxable + $gstAmount;

            $quotation->items()->create([
                ...$preparedItem,
                'taxable_amount' => $itemTaxable,
                'cgst_amount' => $cgst,
                'sgst_amount' => $sgst,
                'total_amount' => $itemTotal,
            ]);

            $finalTaxable += $itemTaxable;
            $finalCgst += $cgst;
            $finalSgst += $sgst;
            $finalGrandTotal += $itemTotal;
        }

        $quotation->update([
            'subtotal' => $subtotal,
            'discount_amount' => $totalLineDiscount + $headerDiscount,
            'taxable_amount' => $finalTaxable,
            'cgst_amount' => $finalCgst,
            'sgst_amount' => $finalSgst,
            'igst_amount' => $igstTotal,
            'grand_total' => $finalGrandTotal,
        ]);
    }

    /**
     * Generate a unique quotation number.
     */
    private function generateQuotationNumber(): string
    {
        $nextId = (int) Quotation::withoutGlobalScopes()
            ->lockForUpdate()
            ->max('id') + 1;

        return 'QUO-' . now()->format('Y') . '-' . str_pad(
            (string) $nextId,
            5,
            '0',
            STR_PAD_LEFT
        );
    }

    /**
     * Automatically mark past-validity quotations as expired.
     */
    private function updateExpiredQuotations(): void
    {
        Quotation::whereDate('valid_until', '<', today())
            ->whereIn('status', ['draft', 'sent'])
            ->update([
                'status' => 'expired',
            ]);
    }
}
