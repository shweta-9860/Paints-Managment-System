<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\POSBill;
use App\Models\POSBillItem;
use App\Models\POSPayment;
use App\Models\PurchaseInvoice;
use App\Models\Expense;
use App\Models\SalesReturn;
use App\Models\SalesReturnItem;
use App\Models\Inventory;
use App\Models\StockLedger;
use App\Models\Customer;
use App\Models\CustomerLedgerEntry;
use App\Models\CustomerPayment;
use App\Models\Supplier;
use App\Models\SupplierLedger;
use App\Models\SupplierPayment;
use App\Models\SupplierPaymentAllocation;

class ReportsController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Common Date Filters
    |--------------------------------------------------------------------------
    */

    private function reportDates(Request $request): array
    {
        $validated = $request->validate([
            'from_date' => 'nullable|date',
            'to_date' => 'nullable|date|after_or_equal:from_date',
        ]);

        return [
            'fromDate' => $validated['from_date']
                ?? now()->startOfMonth()->toDateString(),

            'toDate' => $validated['to_date']
                ?? now()->toDateString(),
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Main Reports Dashboard
    |--------------------------------------------------------------------------
    */

    public function index(Request $request)
    {
        $validated = $request->validate([
            'from_date' => 'nullable|date',
            'to_date' => 'nullable|date|after_or_equal:from_date',
        ]);

        $fromDate = $validated['from_date']
            ?? now()->startOfMonth()->toDateString();

        $toDate = $validated['to_date']
            ?? now()->toDateString();

        // SALES
        $salesQuery = POSBill::where('status', 'completed')
            ->whereDate('bill_date', '>=', $fromDate)
            ->whereDate('bill_date', '<=', $toDate);

        $totalSales = (clone $salesQuery)->sum('grand_total');
        $totalReceived = (clone $salesQuery)->sum('paid_amount');
        $pendingPayments = (clone $salesQuery)->sum('balance_due');
        $totalGST = (clone $salesQuery)->sum('tax_total');
        $totalBills = (clone $salesQuery)->count();

        // PURCHASES
        $totalPurchases = PurchaseInvoice::whereDate(
            'invoice_date', '>=', $fromDate
        )->whereDate(
            'invoice_date', '<=', $toDate
        )->sum('total_amount');

        $totalPurchaseInvoices = PurchaseInvoice::whereDate(
            'invoice_date', '>=', $fromDate
        )->whereDate(
            'invoice_date', '<=', $toDate
        )->count();

        // EXPENSES
        $totalExpenses = Expense::whereDate(
            'expense_date', '>=', $fromDate
        )->whereDate(
            'expense_date', '<=', $toDate
        )->sum('amount');

        $totalExpenseEntries = Expense::whereDate(
            'expense_date', '>=', $fromDate
        )->whereDate(
            'expense_date', '<=', $toDate
        )->count();

        // SALES RETURNS
        $returnsQuery = SalesReturn::where('status', 'completed')
            ->whereDate('return_date', '>=', $fromDate)
            ->whereDate('return_date', '<=', $toDate);

        $totalReturns = (clone $returnsQuery)->sum('total_amount');
        $totalReturnCount = (clone $returnsQuery)->count();

        // CURRENT STOCK
        $totalStockProducts = Inventory::count();

        $lowStockProducts = Inventory::whereColumn(
            'quantity', '<=', 'minimum_stock'
        )->count();

        $totalStockQuantity = Inventory::sum('quantity');

        $stockValue = Inventory::selectRaw(
            'COALESCE(SUM(quantity * average_cost), 0) as total'
        )->value('total');

        return view('reports.index', compact(
            'fromDate',
            'toDate',
            'totalSales',
            'totalReceived',
            'pendingPayments',
            'totalGST',
            'totalBills',
            'totalPurchases',
            'totalPurchaseInvoices',
            'totalExpenses',
            'totalExpenseEntries',
            'totalReturns',
            'totalReturnCount',
            'totalStockProducts',
            'lowStockProducts',
            'totalStockQuantity',
            'stockValue'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | 1. Sales Report
    |--------------------------------------------------------------------------
    */

    public function sales(Request $request)
    {
        $dates = $this->reportDates($request);

        $query = POSBill::with(['customer', 'items', 'payments'])
            ->where('status', 'completed')
            ->whereDate('bill_date', '>=', $dates['fromDate'])
            ->whereDate('bill_date', '<=', $dates['toDate']);

        $totalSales = (clone $query)->sum('grand_total');
        $totalReceived = (clone $query)->sum('paid_amount');
        $totalPending = (clone $query)->sum('balance_due');
        $totalGST = (clone $query)->sum('tax_total');
        $totalBills = (clone $query)->count();

        $bills = $query->latest('bill_date')
            ->paginate(20)
            ->withQueryString();

        return view('reports.sales', array_merge($dates, compact(
            'bills',
            'totalSales',
            'totalReceived',
            'totalPending',
            'totalGST',
            'totalBills'
        )));
    }

    /*
    |--------------------------------------------------------------------------
    | 2. Purchase Report
    |--------------------------------------------------------------------------
    */

    public function purchase(Request $request)
    {
        $dates = $this->reportDates($request);

        $query = PurchaseInvoice::with(['supplier', 'items', 'allocations'])
            ->whereDate('invoice_date', '>=', $dates['fromDate'])
            ->whereDate('invoice_date', '<=', $dates['toDate']);

        $totalPurchases = (clone $query)->sum('total_amount');
        $totalInvoices = (clone $query)->count();

        $invoices = $query->latest('invoice_date')
            ->paginate(20)
            ->withQueryString();

        return view('reports.purchase', array_merge($dates, compact(
            'invoices',
            'totalPurchases',
            'totalInvoices'
        )));
    }

    /*
    |--------------------------------------------------------------------------
    | 3. Stock Report
    |--------------------------------------------------------------------------
    */

    public function stock(Request $request)
    {
        $dates = $this->reportDates($request);

        $inventories = Inventory::with(['product', 'variant'])
            ->orderBy('quantity')
            ->paginate(20)
            ->withQueryString();

        $totalProducts = Inventory::count();

        $lowStockProducts = Inventory::whereColumn(
            'quantity', '<=', 'minimum_stock'
        )->count();

        $totalQuantity = Inventory::sum('quantity');

        $stockValue = Inventory::selectRaw(
            'COALESCE(SUM(quantity * average_cost), 0) as total'
        )->value('total');

        $movements = StockLedger::with([
            'inventory.product',
            'inventory.variant'
        ])
            ->whereDate('created_at', '>=', $dates['fromDate'])
            ->whereDate('created_at', '<=', $dates['toDate'])
            ->latest()
            ->paginate(20, ['*'], 'movement_page')
            ->withQueryString();

        return view('reports.stock', array_merge($dates, compact(
            'inventories',
            'totalProducts',
            'lowStockProducts',
            'totalQuantity',
            'stockValue',
            'movements'
        )));
    }

    /*
    |--------------------------------------------------------------------------
    | 4. Profit & Loss Report
    |--------------------------------------------------------------------------
    */

    public function profit(Request $request)
    {
        $dates = $this->reportDates($request);

        $bills = POSBill::where('status', 'completed')
            ->whereDate('bill_date', '>=', $dates['fromDate'])
            ->whereDate('bill_date', '<=', $dates['toDate'])
            ->with('items.product', 'items.variant')
            ->get();

        $salesAmount = 0;
        $costOfGoodsSold = 0;

        foreach ($bills as $bill) {
            foreach ($bill->items as $item) {
                $salesAmount += (float) $item->taxable_amount;

                $purchasePrice = $item->variant
                    ? (float) $item->variant->purchase_price
                    : (float) ($item->product->purchase_price ?? 0);

                $costOfGoodsSold +=
                    (float) $item->quantity * $purchasePrice;
            }
        }

        $returns = SalesReturn::where('status', 'completed')
            ->whereDate('return_date', '>=', $dates['fromDate'])
            ->whereDate('return_date', '<=', $dates['toDate'])
            ->with('items')
            ->get();

        $returnAmount = 0;

        foreach ($returns as $return) {
            foreach ($return->items as $item) {
                $returnTax = (float) $item->cgst_amount
                    + (float) $item->sgst_amount
                    + (float) $item->igst_amount;

                $returnAmount += max(
                    0,
                    (float) $item->total_amount - $returnTax
                );
            }
        }

        $expenses = Expense::whereDate(
            'expense_date', '>=', $dates['fromDate']
        )->whereDate(
            'expense_date', '<=', $dates['toDate']
        )->sum('amount');

        $netSales = $salesAmount - $returnAmount;
        $grossProfit = $netSales - $costOfGoodsSold;
        $netProfit = $grossProfit - $expenses;

        return view('reports.profit', array_merge($dates, compact(
            'salesAmount',
            'returnAmount',
            'netSales',
            'costOfGoodsSold',
            'grossProfit',
            'expenses',
            'netProfit'
        )));
    }

    /*
    |--------------------------------------------------------------------------
    | 5. GST Report
    |--------------------------------------------------------------------------
    */

    public function gst(Request $request)
    {
        $dates = $this->reportDates($request);

        $sales = POSBill::where('status', 'completed')
            ->whereDate('bill_date', '>=', $dates['fromDate'])
            ->whereDate('bill_date', '<=', $dates['toDate']);

        $totalSales = (clone $sales)->sum('taxable_amount');
        $cgst = (clone $sales)->sum('cgst_amount');
        $sgst = (clone $sales)->sum('sgst_amount');
        $igst = (clone $sales)->sum('igst_amount');
        $totalGST = (clone $sales)->sum('tax_total');

        $returns = SalesReturn::where('status', 'completed')
            ->whereDate('return_date', '>=', $dates['fromDate'])
            ->whereDate('return_date', '<=', $dates['toDate']);

        $returnCGST = (clone $returns)->sum('cgst_amount');
        $returnSGST = (clone $returns)->sum('sgst_amount');
        $returnIGST = (clone $returns)->sum('igst_amount');
        $returnGST = $returnCGST + $returnSGST + $returnIGST;

        return view('reports.gst', array_merge($dates, compact(
            'totalSales',
            'cgst',
            'sgst',
            'igst',
            'totalGST',
            'returnCGST',
            'returnSGST',
            'returnIGST',
            'returnGST'
        )));
    }

    /*
    |--------------------------------------------------------------------------
    | 6. Customer Report
    |--------------------------------------------------------------------------
    */

    public function customer(Request $request)
    {
        $dates = $this->reportDates($request);

        $customers = Customer::with([
            'ledgerEntries' => function ($query) use ($dates) {
                $query->whereDate(
                    'entry_date', '>=', $dates['fromDate']
                )->whereDate(
                    'entry_date', '<=', $dates['toDate']
                )->latest('entry_date');
            },
            'payments' => function ($query) use ($dates) {
                $query->whereDate(
                    'payment_date', '>=', $dates['fromDate']
                )->whereDate(
                    'payment_date', '<=', $dates['toDate']
                );
            }
        ])
            ->withSum('ledgerEntries as total_debit', 'debit')
            ->withSum('ledgerEntries as total_credit', 'credit')
            ->orderBy('name')
            ->paginate(20)
            ->withQueryString();

        $totalCustomers = Customer::count();

        return view('reports.customer', array_merge($dates, compact(
            'customers',
            'totalCustomers'
        )));
    }

    /*
    |--------------------------------------------------------------------------
    | 7. Supplier Report
    |--------------------------------------------------------------------------
    */

    public function supplier(Request $request)
    {
        $dates = $this->reportDates($request);

        $suppliers = Supplier::with([
            'ledgerEntries' => function ($query) use ($dates) {
                $query->whereDate(
                    'transaction_date', '>=', $dates['fromDate']
                )->whereDate(
                    'transaction_date', '<=', $dates['toDate']
                )->latest('transaction_date');
            },
            'payments' => function ($query) use ($dates) {
                $query->whereDate(
                    'payment_date', '>=', $dates['fromDate']
                )->whereDate(
                    'payment_date', '<=', $dates['toDate']
                );
            }
        ])
            ->withSum('ledgerEntries as total_debit', 'debit')
            ->withSum('ledgerEntries as total_credit', 'credit')
            ->orderBy('supplier_name')
            ->paginate(20)
            ->withQueryString();

        $totalSuppliers = Supplier::count();

        return view('reports.supplier', array_merge($dates, compact(
            'suppliers',
            'totalSuppliers'
        )));
    }

    /*
    |--------------------------------------------------------------------------
    | 8. Expense Report
    |--------------------------------------------------------------------------
    */

    public function expense(Request $request)
    {
        $dates = $this->reportDates($request);

        $query = Expense::with(['category', 'createdBy'])
            ->whereDate('expense_date', '>=', $dates['fromDate'])
            ->whereDate('expense_date', '<=', $dates['toDate']);

        $totalExpenses = (clone $query)->sum('amount');
        $totalEntries = (clone $query)->count();

        $expenses = $query->latest('expense_date')
            ->paginate(20)
            ->withQueryString();

        return view('reports.expense', array_merge($dates, compact(
            'expenses',
            'totalExpenses',
            'totalEntries'
        )));
    }

    /*
    |--------------------------------------------------------------------------
    | 9. Payment Report
    |--------------------------------------------------------------------------
    */

    
public function payment(Request $request)
{
    $dates = $this->reportDates($request);

    // POS payments - restrict through branch-scoped parent bill
    $posQuery = POSPayment::with('bill.customer')
        ->whereDate('paid_at', '>=', $dates['fromDate'])
        ->whereDate('paid_at', '<=', $dates['toDate'])
        ->whereHas('bill', function ($query) {
            $query->where('status', 'completed');
        });

    $posPayments = (clone $posQuery)
        ->latest('paid_at')
        ->paginate(20, ['*'], 'pos_page')
        ->withQueryString();

    // Customer payments
    $customerQuery = CustomerPayment::with('customer')
        ->whereDate('payment_date', '>=', $dates['fromDate'])
        ->whereDate('payment_date', '<=', $dates['toDate']);

    $customerPayments = (clone $customerQuery)
        ->latest('payment_date')
        ->paginate(20, ['*'], 'customer_page')
        ->withQueryString();

    // Supplier payments
    $supplierQuery = SupplierPayment::with('supplier')
        ->whereDate('payment_date', '>=', $dates['fromDate'])
        ->whereDate('payment_date', '<=', $dates['toDate']);

    $supplierPayments = (clone $supplierQuery)
        ->latest('payment_date')
        ->paginate(20, ['*'], 'supplier_page')
        ->withQueryString();

    $totalPOSPayments = (clone $posQuery)->sum('amount');

    $totalCustomerPayments = (clone $customerQuery)->sum('amount');

    $totalSupplierPayments = (clone $supplierQuery)->sum('amount');

    return view('reports.payment', array_merge($dates, compact(
        'posPayments',
        'customerPayments',
        'supplierPayments',
        'totalPOSPayments',
        'totalCustomerPayments',
        'totalSupplierPayments'
    )));
}
/*
    |--------------------------------------------------------------------------
    | 10. Sales Return Report
    |--------------------------------------------------------------------------
    */

    public function returns(Request $request)
    {
        $dates = $this->reportDates($request);

        $query = SalesReturn::with([
            'customer',
            'bill',
            'items',
            'creator'
        ])
            ->where('status', 'completed')
            ->whereDate('return_date', '>=', $dates['fromDate'])
            ->whereDate('return_date', '<=', $dates['toDate']);

        $totalReturns = (clone $query)->sum('total_amount');
        $totalRefunds = (clone $query)->sum('refund_amount');
        $totalAdjusted = (clone $query)->sum('adjusted_amount');
        $totalReturnCount = (clone $query)->count();

        $returnRecords = $query->latest('return_date')
            ->paginate(20)
            ->withQueryString();

        return view('reports.returns', array_merge($dates, compact(
            'returnRecords',
            'totalReturns',
            'totalRefunds',
            'totalAdjusted',
            'totalReturnCount'
        )));
    }

/*
|--------------------------------------------------------------------------
| Sales Report PDF Export
|--------------------------------------------------------------------------
*/

public function exportSalesPdf(Request $request)
{
    $dates = $this->reportDates($request);

    $query = POSBill::with('customer')
        ->where('status', 'completed')
        ->whereDate('bill_date', '>=', $dates['fromDate'])
        ->whereDate('bill_date', '<=', $dates['toDate']);

    $bills = $query->latest('bill_date')->get();

    $totalSales = $bills->sum('grand_total');
    $totalReceived = $bills->sum('paid_amount');
    $totalPending = $bills->sum('balance_due');
    $totalGST = $bills->sum('tax_total');
    $totalBills = $bills->count();

    $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView(
        'reports.sales-pdf',
        array_merge($dates, compact(
            'bills',
            'totalSales',
            'totalReceived',
            'totalPending',
            'totalGST',
            'totalBills'
        ))
    )->setPaper('a4', 'portrait');

    return $pdf->download('sales-report.pdf');
}

/*
|--------------------------------------------------------------------------
| Sales Report Excel Export
|--------------------------------------------------------------------------
*/

public function exportSalesExcel(Request $request)
{
    $dates = $this->reportDates($request);

    $fromDate = $dates['fromDate'];
    $toDate = $dates['toDate'];

    $export = new class($fromDate, $toDate) implements
        \Maatwebsite\Excel\Concerns\FromCollection,
        \Maatwebsite\Excel\Concerns\WithHeadings {

        private $fromDate;
        private $toDate;

        public function __construct($fromDate, $toDate)
        {
            $this->fromDate = $fromDate;
            $this->toDate = $toDate;
        }

        public function collection(): \Illuminate\Support\Collection
        {
            return \App\Models\POSBill::with('customer')
                ->where('status', 'completed')
                ->whereDate('bill_date', '>=', $this->fromDate)
                ->whereDate('bill_date', '<=', $this->toDate)
                ->latest('bill_date')
                ->get()
                ->map(function ($bill) {
                    return [
                        'Invoice Number' => $bill->invoice_number,
                        'Date' => $bill->bill_date,
                        'Customer' => $bill->customer->name ?? 'Walk-in Customer',
                        'Subtotal' => $bill->subtotal,
                        'GST' => $bill->tax_total,
                        'Grand Total' => $bill->grand_total,
                        'Received' => $bill->paid_amount,
                        'Pending' => $bill->balance_due,
                        'Status' => $bill->status,
                    ];
                });
        }

        public function headings(): array
        {
            return [
                'Invoice Number',
                'Date',
                'Customer',
                'Subtotal',
                'GST',
                'Grand Total',
                'Received',
                'Pending',
                'Status',
            ];
        }
    };

    return \Maatwebsite\Excel\Facades\Excel::download(
        $export,
        'sales-report.xlsx'
    );
}
/*
|--------------------------------------------------------------------------
| Common Report Export System
|--------------------------------------------------------------------------
*/

private function getReportViewData(Request $request, string $method)
{
    $response = app()->call([$this, $method], [
        'request' => $request
    ]);

    if (!$response instanceof \Illuminate\View\View) {
        throw new \RuntimeException('Report view could not be generated.');
    }

    return $response;
}

/*
|--------------------------------------------------------------------------
| Common PDF Export
|--------------------------------------------------------------------------
*/

private function downloadReportPdf(
    Request $request,
    string $method,
    string $filename
) {
    $reportView = $this->getReportViewData($request, $method);

    $html = $reportView->render();

    return \Barryvdh\DomPDF\Facade\Pdf::loadHTML($html)
        ->setPaper('a4', 'landscape')
        ->download($filename);
}

/*
|--------------------------------------------------------------------------
| Common Excel Export
|--------------------------------------------------------------------------
*/

private function downloadReportExcel(
    Request $request,
    string $method,
    string $filename
) {
    $reportView = $this->getReportViewData($request, $method);

    $data = $reportView->getData();

    $rows = [];
    $headers = [];

    foreach ($data as $key => $value) {

        if ($value instanceof \Illuminate\Pagination\AbstractPaginator) {
            $value = $value->getCollection();
        }

        if ($value instanceof \Illuminate\Support\Collection) {

            foreach ($value as $record) {

                if ($record instanceof \Illuminate\Database\Eloquent\Model) {
                    $record = $record->toArray();
                } elseif (is_object($record)) {
                    $record = (array) $record;
                }

                if (!is_array($record)) {
                    continue;
                }

                $flatRecord = \Illuminate\Support\Arr::dot($record);

                foreach ($flatRecord as $column => $cellValue) {
                    if (!in_array($column, $headers, true)) {
                        $headers[] = $column;
                    }
                }

                $rows[] = $flatRecord;
            }
        }
    }

    // Summary-only reports such as Profit and GST
    if (empty($rows)) {
        foreach ($data as $key => $value) {
            if (is_scalar($value) || $value === null) {
                $rows[] = [
                    'Report Field' => $key,
                    'Value' => $value,
                ];
            }
        }

        $headers = ['Report Field', 'Value'];
    }

    $exportRows = [];

    foreach ($rows as $row) {
        $exportRow = [];

        foreach ($headers as $header) {
            $value = $row[$header] ?? '';

            if (is_array($value) || is_object($value)) {
                $value = json_encode($value);
            }

            $exportRow[] = $value;
        }

        $exportRows[] = $exportRow;
    }

    $export = new class($headers, $exportRows) implements
        \Maatwebsite\Excel\Concerns\FromArray,
        \Maatwebsite\Excel\Concerns\WithHeadings {

        private $headers;
        private $rows;

        public function __construct(array $headers, array $rows)
        {
            $this->headers = $headers;
            $this->rows = $rows;
        }

        public function array(): array
        {
            return $this->rows;
        }

        public function headings(): array
        {
            return $this->headers;
        }
    };

    return \Maatwebsite\Excel\Facades\Excel::download(
        $export,
        $filename
    );
}

/*
|--------------------------------------------------------------------------
| SALES EXPORT
|--------------------------------------------------------------------------
*/





/*
|--------------------------------------------------------------------------
| PURCHASE EXPORT
|--------------------------------------------------------------------------
*/

public function exportPurchasePdf(Request $request)
{
    $dates = $this->reportDates($request);

    $invoices = PurchaseInvoice::with('supplier')
        ->whereDate('invoice_date', '>=', $dates['fromDate'])
        ->whereDate('invoice_date', '<=', $dates['toDate'])
        ->latest('invoice_date')
        ->get();

    $totalPurchases = $invoices->sum('total_amount');
    $totalInvoices = $invoices->count();

    $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView(
        'reports.purchase-pdf',
        array_merge($dates, compact(
            'invoices',
            'totalPurchases',
            'totalInvoices'
        ))
    )->setPaper('a4', 'landscape');

    return $pdf->download('purchase-report.pdf');
}

public function exportPurchaseExcel(Request $request)
{
    return $this->downloadReportExcel(
        $request,
        'purchase',
        'purchase-report.xlsx'
    );
}

/*
|--------------------------------------------------------------------------
| STOCK EXPORT
|--------------------------------------------------------------------------
*/

public function exportStockPdf(Request $request)
{
    $dates = $this->reportDates($request);

    $inventories = Inventory::with(['product', 'variant'])
        ->orderBy('quantity')
        ->get();

    $totalProducts = Inventory::count();

    $lowStockProducts = Inventory::whereColumn(
        'quantity', '<=', 'minimum_stock'
    )->count();

    $totalQuantity = Inventory::sum('quantity');

    $stockValue = Inventory::selectRaw(
        'COALESCE(SUM(quantity * average_cost), 0) as total'
    )->value('total');

    $movements = StockLedger::with([
        'inventory.product',
        'inventory.variant'
    ])
        ->whereDate('created_at', '>=', $dates['fromDate'])
        ->whereDate('created_at', '<=', $dates['toDate'])
        ->latest()
        ->get();

    $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView(
        'reports.stock-pdf',
        array_merge($dates, compact(
            'inventories',
            'totalProducts',
            'lowStockProducts',
            'totalQuantity',
            'stockValue',
            'movements'
        ))
    )->setPaper('a4', 'landscape');

    return $pdf->download('stock-report.pdf');
}

public function exportStockExcel(Request $request)
{
    return $this->downloadReportExcel(
        $request,
        'stock',
        'stock-report.xlsx'
    );
}

/*
|--------------------------------------------------------------------------
| PROFIT & LOSS EXPORT
|--------------------------------------------------------------------------
*/

public function exportProfitPdf(Request $request)
{
    $dates = $this->reportDates($request);

    $bills = POSBill::where('status', 'completed')
        ->whereDate('bill_date', '>=', $dates['fromDate'])
        ->whereDate('bill_date', '<=', $dates['toDate'])
        ->with('items.product', 'items.variant')
        ->get();

    $salesAmount = 0;
    $costOfGoodsSold = 0;

    foreach ($bills as $bill) {
        foreach ($bill->items as $item) {
            $salesAmount += (float) $item->taxable_amount;

            $purchasePrice = $item->variant
                ? (float) $item->variant->purchase_price
                : (float) ($item->product->purchase_price ?? 0);

            $costOfGoodsSold +=
                (float) $item->quantity * $purchasePrice;
        }
    }

    $returns = SalesReturn::where('status', 'completed')
        ->whereDate('return_date', '>=', $dates['fromDate'])
        ->whereDate('return_date', '<=', $dates['toDate'])
        ->with('items')
        ->get();

    $returnAmount = 0;

    foreach ($returns as $return) {
        foreach ($return->items as $item) {
            $returnTax = (float) $item->cgst_amount
                + (float) $item->sgst_amount
                + (float) $item->igst_amount;

            $returnAmount += max(
                0,
                (float) $item->total_amount - $returnTax
            );
        }
    }

    $expenses = Expense::whereDate(
        'expense_date', '>=', $dates['fromDate']
    )->whereDate(
        'expense_date', '<=', $dates['toDate']
    )->sum('amount');

    $netSales = $salesAmount - $returnAmount;
    $grossProfit = $netSales - $costOfGoodsSold;
    $netProfit = $grossProfit - $expenses;

    $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView(
        'reports.profit-pdf',
        array_merge($dates, compact(
            'salesAmount',
            'returnAmount',
            'netSales',
            'costOfGoodsSold',
            'grossProfit',
            'expenses',
            'netProfit'
        ))
    )->setPaper('a4', 'portrait');

    return $pdf->download('profit-loss-report.pdf');
}

public function exportProfitExcel(Request $request)
{
    return $this->downloadReportExcel(
        $request,
        'profit',
        'profit-loss-report.xlsx'
    );
}

/*
|--------------------------------------------------------------------------
| GST EXPORT
|--------------------------------------------------------------------------
*/

public function exportGstPdf(Request $request)
{
    $dates = $this->reportDates($request);

    $sales = POSBill::where('status', 'completed')
        ->whereDate('bill_date', '>=', $dates['fromDate'])
        ->whereDate('bill_date', '<=', $dates['toDate']);

    $totalSales = (clone $sales)->sum('taxable_amount');
    $cgst = (clone $sales)->sum('cgst_amount');
    $sgst = (clone $sales)->sum('sgst_amount');
    $igst = (clone $sales)->sum('igst_amount');
    $totalGST = (clone $sales)->sum('tax_total');

    $returns = SalesReturn::where('status', 'completed')
        ->whereDate('return_date', '>=', $dates['fromDate'])
        ->whereDate('return_date', '<=', $dates['toDate']);

    $returnCGST = (clone $returns)->sum('cgst_amount');
    $returnSGST = (clone $returns)->sum('sgst_amount');
    $returnIGST = (clone $returns)->sum('igst_amount');

    $returnGST = $returnCGST + $returnSGST + $returnIGST;

    $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView(
        'reports.gst-pdf',
        array_merge($dates, compact(
            'totalSales',
            'cgst',
            'sgst',
            'igst',
            'totalGST',
            'returnCGST',
            'returnSGST',
            'returnIGST',
            'returnGST'
        ))
    )->setPaper('a4', 'portrait');

    return $pdf->download('gst-report.pdf');
}

public function exportGstExcel(Request $request)
{
    $dates = $this->reportDates($request);

    $sales = POSBill::where('status', 'completed')
        ->whereDate('bill_date', '>=', $dates['fromDate'])
        ->whereDate('bill_date', '<=', $dates['toDate']);

    $totalSales = (clone $sales)->sum('taxable_amount');
    $cgst = (clone $sales)->sum('cgst_amount');
    $sgst = (clone $sales)->sum('sgst_amount');
    $igst = (clone $sales)->sum('igst_amount');
    $totalGST = (clone $sales)->sum('tax_total');

    $returns = SalesReturn::where('status', 'completed')
        ->whereDate('return_date', '>=', $dates['fromDate'])
        ->whereDate('return_date', '<=', $dates['toDate']);

    $returnCGST = (clone $returns)->sum('cgst_amount');
    $returnSGST = (clone $returns)->sum('sgst_amount');
    $returnIGST = (clone $returns)->sum('igst_amount');
    $returnGST = $returnCGST + $returnSGST + $returnIGST;

    $rows = collect([
        ['GST REPORT', 'Amount'],
        ['Report From', $dates['fromDate']],
        ['Report To', $dates['toDate']],
        ['Taxable Sales', $totalSales],
        ['CGST Collected', $cgst],
        ['SGST Collected', $sgst],
        ['IGST Collected', $igst],
        ['Total GST Collected', $totalGST],
        ['Return CGST', $returnCGST],
        ['Return SGST', $returnSGST],
        ['Return IGST', $returnIGST],
        ['Total GST on Returns', $returnGST],
        ['Net GST', $totalGST - $returnGST],
    ]);

    return \Maatwebsite\Excel\Facades\Excel::download(
        new class($rows) implements
            \Maatwebsite\Excel\Concerns\FromCollection,
            \Maatwebsite\Excel\Concerns\WithHeadings {

            protected $rows;

            public function __construct($rows)
            {
                $this->rows = $rows;
            }

            public function collection()
            {
                return $this->rows->slice(1)->values();
            }

            public function headings(): array
            {
                return ['Description', 'Amount'];
            }
        },
        'gst-report.xlsx'
    );
}

/*
|--------------------------------------------------------------------------
| CUSTOMER EXPORT
|--------------------------------------------------------------------------
*/

public function exportCustomerPdf(Request $request)
{
    $dates = $this->reportDates($request);

    $customers = Customer::with([
        'ledgerEntries' => function ($query) use ($dates) {
            $query->whereDate('entry_date', '>=', $dates['fromDate'])
                ->whereDate('entry_date', '<=', $dates['toDate'])
                ->latest('entry_date');
        },
        'payments' => function ($query) use ($dates) {
            $query->whereDate('payment_date', '>=', $dates['fromDate'])
                ->whereDate('payment_date', '<=', $dates['toDate']);
        }
    ])->orderBy('name')->get();

    $totalCustomers = Customer::count();

    $totalDebit = $customers->sum(
        fn($customer) => $customer->ledgerEntries->sum('debit')
    );

    $totalCredit = $customers->sum(
        fn($customer) => $customer->ledgerEntries->sum('credit')
    );

    $totalPayments = $customers->sum(
        fn($customer) => $customer->payments->sum('amount')
    );

    $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView(
        'reports.customer-pdf',
        array_merge($dates, compact(
            'customers',
            'totalCustomers',
            'totalDebit',
            'totalCredit',
            'totalPayments'
        ))
    )->setPaper('a4', 'landscape');

    return $pdf->download('customer-report.pdf');
}

public function exportCustomerExcel(Request $request)
{
    $dates = $this->reportDates($request);

    $customers = Customer::with([
        'ledgerEntries' => function ($query) use ($dates) {
            $query->whereDate('entry_date', '>=', $dates['fromDate'])
                ->whereDate('entry_date', '<=', $dates['toDate']);
        },
        'payments' => function ($query) use ($dates) {
            $query->whereDate('payment_date', '>=', $dates['fromDate'])
                ->whereDate('payment_date', '<=', $dates['toDate']);
        }
    ])->orderBy('name')->get();

    $rows = $customers->map(function ($customer) {

        $debit = (float) $customer->ledgerEntries->sum('debit');
        $credit = (float) $customer->ledgerEntries->sum('credit');
        $payments = (float) $customer->payments->sum('amount');

        return [
            $customer->customer_code,
            $customer->name,
            $customer->phone,
            $customer->customer_type,
            (float) $customer->opening_balance,
            $debit,
            $credit,
            $payments,
            $debit - $credit,
            (float) $customer->credit_limit,
            $customer->status ? 'Active' : 'Inactive',
        ];
    });

    return \Maatwebsite\Excel\Facades\Excel::download(
        new class($rows) implements
            \Maatwebsite\Excel\Concerns\FromCollection,
            \Maatwebsite\Excel\Concerns\WithHeadings {

            protected $rows;

            public function __construct($rows)
            {
                $this->rows = $rows;
            }

            public function collection()
            {
                return $this->rows;
            }

            public function headings(): array
            {
                return [
                    'Customer Code',
                    'Customer Name',
                    'Phone',
                    'Customer Type',
                    'Opening Balance',
                    'Period Debit',
                    'Period Credit',
                    'Period Payments',
                    'Period Net',
                    'Credit Limit',
                    'Status',
                ];
            }
        },
        'customer-report.xlsx'
    );
}

/*
|--------------------------------------------------------------------------
| SUPPLIER EXPORT
|--------------------------------------------------------------------------
*/

public function exportSupplierPdf(Request $request)
{
    $dates = $this->reportDates($request);

    $suppliers = Supplier::with([
        'ledgerEntries' => function ($query) use ($dates) {
            $query->whereDate('transaction_date', '>=', $dates['fromDate'])
                ->whereDate('transaction_date', '<=', $dates['toDate'])
                ->latest('transaction_date');
        },
        'payments' => function ($query) use ($dates) {
            $query->whereDate('payment_date', '>=', $dates['fromDate'])
                ->whereDate('payment_date', '<=', $dates['toDate']);
        }
    ])->orderBy('supplier_name')->get();

    $totalSuppliers = Supplier::count();

    $totalDebit = $suppliers->sum(
        fn($supplier) => $supplier->ledgerEntries->sum('debit')
    );

    $totalCredit = $suppliers->sum(
        fn($supplier) => $supplier->ledgerEntries->sum('credit')
    );

    $totalPayments = $suppliers->sum(
        fn($supplier) => $supplier->payments->sum('amount')
    );

    $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView(
        'reports.supplier-pdf',
        array_merge($dates, compact(
            'suppliers',
            'totalSuppliers',
            'totalDebit',
            'totalCredit',
            'totalPayments'
        ))
    )->setPaper('a4', 'landscape');

    return $pdf->download('supplier-report.pdf');
}

public function exportSupplierExcel(Request $request)
{
    $dates = $this->reportDates($request);

    $suppliers = Supplier::with([
        'ledgerEntries' => function ($query) use ($dates) {
            $query->whereDate('transaction_date', '>=', $dates['fromDate'])
                ->whereDate('transaction_date', '<=', $dates['toDate']);
        },
        'payments' => function ($query) use ($dates) {
            $query->whereDate('payment_date', '>=', $dates['fromDate'])
                ->whereDate('payment_date', '<=', $dates['toDate']);
        }
    ])->orderBy('supplier_name')->get();

    $rows = $suppliers->map(function ($supplier) {

        $debit = (float) $supplier->ledgerEntries->sum('debit');
        $credit = (float) $supplier->ledgerEntries->sum('credit');
        $payments = (float) $supplier->payments->sum('amount');

        return [
            $supplier->supplier_code,
            $supplier->supplier_name,
            $supplier->contact_person,
            $supplier->phone,
            $supplier->gstin,
            (float) $supplier->opening_balance,
            $supplier->opening_balance_type,
            $debit,
            $credit,
            $payments,
            $credit - $debit,
            $supplier->is_active ? 'Active' : 'Inactive',
        ];
    });

    return \Maatwebsite\Excel\Facades\Excel::download(
        new class($rows) implements
            \Maatwebsite\Excel\Concerns\FromCollection,
            \Maatwebsite\Excel\Concerns\WithHeadings {

            protected $rows;

            public function __construct($rows)
            {
                $this->rows = $rows;
            }

            public function collection()
            {
                return $this->rows;
            }

            public function headings(): array
            {
                return [
                    'Supplier Code',
                    'Supplier Name',
                    'Contact Person',
                    'Phone',
                    'GSTIN',
                    'Opening Balance',
                    'Opening Balance Type',
                    'Period Debit',
                    'Period Credit',
                    'Period Payments',
                    'Period Net',
                    'Status',
                ];
            }
        },
        'supplier-report.xlsx'
    );
}

/*
|--------------------------------------------------------------------------
| EXPENSE EXPORT
|--------------------------------------------------------------------------
*/


public function exportExpensePdf(Request $request)
{
    $dates = $this->reportDates($request);

    $expenses = Expense::with(['category', 'createdBy'])
        ->whereDate('expense_date', '>=', $dates['fromDate'])
        ->whereDate('expense_date', '<=', $dates['toDate'])
        ->latest('expense_date')
        ->get();

    $totalExpenses = $expenses->sum('amount');
    $totalEntries = $expenses->count();

    $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView(
        'reports.expense-pdf',
        array_merge($dates, compact(
            'expenses',
            'totalExpenses',
            'totalEntries'
        ))
    )->setPaper('a4', 'landscape');

    return $pdf->download('expense-report.pdf');
}



public function exportExpenseExcel(Request $request)
{
    $dates = $this->reportDates($request);

    $expenses = Expense::with(['category', 'createdBy'])
        ->whereDate('expense_date', '>=', $dates['fromDate'])
        ->whereDate('expense_date', '<=', $dates['toDate'])
        ->latest('expense_date')
        ->get();

    $rows = $expenses->map(function ($expense) {
        return [
            $expense->expense_date
                ? \Carbon\Carbon::parse($expense->expense_date)->format('d-m-Y')
                : 'N/A',
            $expense->title,
            $expense->category->name ?? 'Uncategorized',
            (float) $expense->amount,
            ucfirst(str_replace('_', ' ', $expense->payment_mode ?? 'N/A')),
            $expense->payment_reference ?? 'N/A',
            $expense->createdBy->name ?? 'N/A',
            $expense->notes ?? 'N/A',
        ];
    });

    return \Maatwebsite\Excel\Facades\Excel::download(
        new class($rows) implements
            \Maatwebsite\Excel\Concerns\FromCollection,
            \Maatwebsite\Excel\Concerns\WithHeadings {

            protected $rows;

            public function __construct($rows)
            {
                $this->rows = $rows;
            }

            public function collection()
            {
                return $this->rows;
            }

            public function headings(): array
            {
                return [
                    'Expense Date',
                    'Expense Title',
                    'Category',
                    'Amount',
                    'Payment Mode',
                    'Payment Reference',
                    'Created By',
                    'Notes',
                ];
            }
        },
        'expense-report.xlsx'
    );
}


/*
|--------------------------------------------------------------------------
| PAYMENT EXPORT
|--------------------------------------------------------------------------
*/


public function exportPaymentPdf(Request $request)
{
    $dates = $this->reportDates($request);

    // POS Payments
    $posPayments = POSPayment::with('bill.customer')
        ->whereDate('paid_at', '>=', $dates['fromDate'])
        ->whereDate('paid_at', '<=', $dates['toDate'])
        ->whereHas('bill', function ($query) {
            $query->where('status', 'completed');
        })
        ->latest('paid_at')
        ->get();

    // Customer Payments
    $customerPayments = CustomerPayment::with('customer')
        ->whereDate('payment_date', '>=', $dates['fromDate'])
        ->whereDate('payment_date', '<=', $dates['toDate'])
        ->latest('payment_date')
        ->get();

    // Supplier Payments
    $supplierPayments = SupplierPayment::with('supplier')
        ->whereDate('payment_date', '>=', $dates['fromDate'])
        ->whereDate('payment_date', '<=', $dates['toDate'])
        ->latest('payment_date')
        ->get();

    $totalPOSPayments = $posPayments->sum('amount');
    $totalCustomerPayments = $customerPayments->sum('amount');
    $totalSupplierPayments = $supplierPayments->sum('amount');

    $totalPayments =
        $totalPOSPayments +
        $totalCustomerPayments +
        $totalSupplierPayments;

    $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView(
        'reports.payment-pdf',
        array_merge($dates, compact(
            'posPayments',
            'customerPayments',
            'supplierPayments',
            'totalPOSPayments',
            'totalCustomerPayments',
            'totalSupplierPayments',
            'totalPayments'
        ))
    )->setPaper('a4', 'landscape');

    return $pdf->download('payment-report.pdf');
}



public function exportPaymentExcel(Request $request)
{
    $dates = $this->reportDates($request);

    // POS Payments
    $posPayments = POSPayment::with('bill.customer')
        ->whereDate('paid_at', '>=', $dates['fromDate'])
        ->whereDate('paid_at', '<=', $dates['toDate'])
        ->whereHas('bill', function ($query) {
            $query->where('status', 'completed');
        })
        ->latest('paid_at')
        ->get();

    // Customer Payments
    $customerPayments = CustomerPayment::with('customer')
        ->whereDate('payment_date', '>=', $dates['fromDate'])
        ->whereDate('payment_date', '<=', $dates['toDate'])
        ->latest('payment_date')
        ->get();

    // Supplier Payments
    $supplierPayments = SupplierPayment::with('supplier')
        ->whereDate('payment_date', '>=', $dates['fromDate'])
        ->whereDate('payment_date', '<=', $dates['toDate'])
        ->latest('payment_date')
        ->get();

    $rows = collect();

    foreach ($posPayments as $payment) {
        $rows->push([
            'POS Payment',
            $payment->paid_at
                ? \Carbon\Carbon::parse($payment->paid_at)->format('d-m-Y H:i')
                : 'N/A',
            $payment->bill->invoice_number ?? 'N/A',
            $payment->bill->customer->name ?? 'Walk-in Customer',
            $payment->payment_method ?? 'N/A',
            $payment->transaction_reference ?? 'N/A',
            (float) $payment->amount,
        ]);
    }

    foreach ($customerPayments as $payment) {
        $rows->push([
            'Customer Payment',
            $payment->payment_date
                ? \Carbon\Carbon::parse($payment->payment_date)->format('d-m-Y')
                : 'N/A',
            $payment->receipt_number ?? 'N/A',
            $payment->customer->name ?? 'N/A',
            $payment->payment_method ?? 'N/A',
            $payment->transaction_reference ?? 'N/A',
            (float) $payment->amount,
        ]);
    }

    foreach ($supplierPayments as $payment) {
        $rows->push([
            'Supplier Payment',
            $payment->payment_date
                ? \Carbon\Carbon::parse($payment->payment_date)->format('d-m-Y')
                : 'N/A',
            $payment->payment_number ?? 'N/A',
            $payment->supplier->supplier_name ?? 'N/A',
            $payment->payment_mode ?? 'N/A',
            $payment->reference_no ?? 'N/A',
            (float) $payment->amount,
        ]);
    }

    return \Maatwebsite\Excel\Facades\Excel::download(
        new class($rows) implements
            \Maatwebsite\Excel\Concerns\FromCollection,
            \Maatwebsite\Excel\Concerns\WithHeadings {

            protected $rows;

            public function __construct($rows)
            {
                $this->rows = $rows;
            }

            public function collection()
            {
                return $this->rows;
            }

            public function headings(): array
            {
                return [
                    'Payment Type',
                    'Payment Date',
                    'Invoice / Receipt / Payment Number',
                    'Customer / Supplier',
                    'Payment Method',
                    'Transaction Reference',
                    'Amount',
                ];
            }
        },
        'payment-report.xlsx'
    );
}


/*
|--------------------------------------------------------------------------
| SALES RETURN EXPORT
|--------------------------------------------------------------------------
*/


public function exportReturnsPdf(Request $request)
{
    $dates = $this->reportDates($request);

    $returnRecords = SalesReturn::with([
        'customer',
        'bill',
        'items',
        'creator'
    ])
        ->where('status', 'completed')
        ->whereDate('return_date', '>=', $dates['fromDate'])
        ->whereDate('return_date', '<=', $dates['toDate'])
        ->latest('return_date')
        ->get();

    $totalReturns = $returnRecords->sum('total_amount');
    $totalRefunds = $returnRecords->sum('refund_amount');
    $totalAdjusted = $returnRecords->sum('adjusted_amount');
    $totalReturnCount = $returnRecords->count();

    $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView(
        'reports.returns-pdf',
        array_merge($dates, compact(
            'returnRecords',
            'totalReturns',
            'totalRefunds',
            'totalAdjusted',
            'totalReturnCount'
        ))
    )->setPaper('a4', 'landscape');

    return $pdf->download('sales-return-report.pdf');
}



public function exportReturnsExcel(Request $request)
{
    $dates = $this->reportDates($request);

    $returnRecords = SalesReturn::with([
        'customer',
        'bill',
        'creator'
    ])
        ->where('status', 'completed')
        ->whereDate('return_date', '>=', $dates['fromDate'])
        ->whereDate('return_date', '<=', $dates['toDate'])
        ->latest('return_date')
        ->get();

    $rows = $returnRecords->map(function ($return, $index) {
        return [
            $index + 1,
            $return->return_number ?? 'N/A',

            $return->return_date
                ? \Carbon\Carbon::parse($return->return_date)->format('d-m-Y')
                : 'N/A',

            $return->bill->invoice_number ?? 'N/A',
            $return->customer->name ?? 'Walk-in Customer',

            ucfirst(str_replace('_', ' ', $return->return_type ?? 'N/A')),
            $return->return_reason ?? 'N/A',

            (float) $return->subtotal,
            (float) $return->cgst_amount,
            (float) $return->sgst_amount,
            (float) $return->igst_amount,
            (float) $return->total_amount,
            (float) $return->refund_amount,
            (float) $return->adjusted_amount,

            ucfirst($return->status ?? 'N/A'),
            $return->creator->name ?? 'N/A',
        ];
    });

    return \Maatwebsite\Excel\Facades\Excel::download(
        new class($rows) implements
            \Maatwebsite\Excel\Concerns\FromCollection,
            \Maatwebsite\Excel\Concerns\WithHeadings {

            protected $rows;

            public function __construct($rows)
            {
                $this->rows = $rows;
            }

            public function collection()
            {
                return $this->rows;
            }

            public function headings(): array
            {
                return [
                    'Sr. No.',
                    'Return Number',
                    'Return Date',
                    'Original Invoice',
                    'Customer',
                    'Return Type',
                    'Return Reason',
                    'Subtotal',
                    'CGST',
                    'SGST',
                    'IGST',
                    'Total Return',
                    'Refund Amount',
                    'Adjusted Amount',
                    'Status',
                    'Created By',
                ];
            }
        },
        'sales-return-report.xlsx'
    );
}

}
