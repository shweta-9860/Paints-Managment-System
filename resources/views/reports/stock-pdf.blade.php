
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Stock Report</title>

    <style>
        @page {
            size: A4 landscape;
            margin: 25px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 9px;
            color: #222;
        }

        h1 {
            text-align: center;
            font-size: 21px;
            margin-bottom: 4px;
        }

        .subtitle {
            text-align: center;
            color: #666;
            margin-bottom: 15px;
        }

        .period {
            text-align: right;
            margin-bottom: 12px;
        }

        .summary {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 18px;
        }

        .summary td {
            border: 1px solid #ccc;
            padding: 10px;
            text-align: center;
            width: 25%;
        }

        .summary strong {
            display: block;
            font-size: 14px;
            margin-top: 5px;
        }

        h3 {
            margin: 16px 0 8px;
            font-size: 13px;
        }

        table.data {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }

        table.data th,
        table.data td {
            border: 1px solid #bbb;
            padding: 5px;
            text-align: left;
        }

        table.data th {
            background: #eeeeee;
            font-weight: bold;
        }

        .footer {
            text-align: center;
            margin-top: 20px;
            color: #777;
            font-size: 8px;
        }
    </style>
</head>

<body>

    <h1>STOCK REPORT</h1>
    <div class="subtitle">ZapPaintPro Business Report</div>

    <div class="period">
        <strong>Report Period:</strong>
        {{ $fromDate }} to {{ $toDate }}
    </div>

    <table class="summary">
        <tr>
            <td>
                Total Products
                <strong>{{ number_format($totalProducts) }}</strong>
            </td>
            <td>
                Total Stock Quantity
                <strong>{{ number_format($totalQuantity, 3) }}</strong>
            </td>
            <td>
                Low Stock Products
                <strong>{{ number_format($lowStockProducts) }}</strong>
            </td>
            <td>
                Total Stock Value
                <strong>₹{{ number_format($stockValue, 2) }}</strong>
            </td>
        </tr>
    </table>

    <h3>Current Stock Details</h3>

    <table class="data">
        <thead>
            <tr>
                <th>Sr.</th>
                <th>Product</th>
                <th>Variant</th>
                <th>Current Stock</th>
                <th>Reserved</th>
                <th>Available</th>
                <th>Minimum Stock</th>
                <th>Average Cost</th>
                <th>Stock Value</th>
                <th>Status</th>
            </tr>
        </thead>

        <tbody>
            @forelse($inventories as $inventory)
                @php
                    $available = $inventory->quantity - $inventory->reserved_quantity;
                    $stockAmount = $inventory->quantity * $inventory->average_cost;
                @endphp

                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $inventory->product->product_name ?? 'N/A' }}</td>
                    <td>{{ $inventory->variant->variant_name ?? 'N/A' }}</td>
                    <td>{{ number_format($inventory->quantity, 3) }}</td>
                    <td>{{ number_format($inventory->reserved_quantity, 3) }}</td>
                    <td>{{ number_format($available, 3) }}</td>
                    <td>{{ number_format($inventory->minimum_stock, 3) }}</td>
                    <td>₹{{ number_format($inventory->average_cost, 2) }}</td>
                    <td>₹{{ number_format($stockAmount, 2) }}</td>
                    <td>
                        @if($inventory->quantity <= 0)
                            Out of Stock
                        @elseif($inventory->quantity <= $inventory->minimum_stock)
                            Low Stock
                        @else
                            In Stock
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="10">No stock records found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <h3>Stock Movement History</h3>

    <table class="data">
        <thead>
            <tr>
                <th>Sr.</th>
                <th>Date</th>
                <th>Product</th>
                <th>Transaction Type</th>
                <th>Reference</th>
                <th>Quantity In</th>
                <th>Quantity Out</th>
                <th>Before Stock</th>
                <th>After Stock</th>
                <th>Unit Cost</th>
                <th>Total Cost</th>
            </tr>
        </thead>

        <tbody>
            @forelse($movements as $movement)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $movement->created_at?->format('d-m-Y h:i A') }}</td>
                    <td>{{ $movement->inventory->product->product_name ?? 'N/A' }}</td>
                    <td>{{ ucfirst(str_replace('_', ' ', $movement->transaction_type)) }}</td>
                    <td>{{ $movement->reference_number ?? 'N/A' }}</td>
                    <td>{{ number_format($movement->quantity_in, 3) }}</td>
                    <td>{{ number_format($movement->quantity_out, 3) }}</td>
                    <td>{{ number_format($movement->before_quantity, 3) }}</td>
                    <td>{{ number_format($movement->after_quantity, 3) }}</td>
                    <td>₹{{ number_format($movement->unit_cost, 2) }}</td>
                    <td>₹{{ number_format($movement->total_cost, 2) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="11">No stock movements found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Generated on {{ now()->format('d-m-Y h:i A') }} | ZapPaintPro
    </div>

</body>
</html>
