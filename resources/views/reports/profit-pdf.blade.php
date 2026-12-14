
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Profit & Loss Report</title>

    <style>
        @page {
            size: A4 portrait;
            margin: 30px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #222;
        }

        h1 {
            text-align: center;
            font-size: 22px;
            margin-bottom: 5px;
        }

        .subtitle {
            text-align: center;
            color: #666;
            margin-bottom: 25px;
        }

        .period {
            text-align: right;
            margin-bottom: 20px;
        }

        .summary {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 25px;
        }

        .summary td {
            border: 1px solid #ccc;
            padding: 12px;
            text-align: center;
            width: 33.33%;
        }

        .summary strong {
            display: block;
            font-size: 15px;
            margin-top: 7px;
        }

        h3 {
            font-size: 15px;
            margin-bottom: 12px;
        }

        .data {
            width: 100%;
            border-collapse: collapse;
        }

        .data th,
        .data td {
            border: 1px solid #bbb;
            padding: 10px;
        }

        .data th {
            background: #eee;
            text-align: left;
        }

        .amount {
            text-align: right;
        }

        .total {
            font-weight: bold;
            background: #f1f1f1;
        }

        .profit {
            color: #16803c;
            font-weight: bold;
        }

        .loss {
            color: #c62828;
            font-weight: bold;
        }

        .footer {
            text-align: center;
            margin-top: 30px;
            color: #777;
            font-size: 9px;
        }
    </style>
</head>

<body>

    <h1>PROFIT & LOSS REPORT</h1>
    <div class="subtitle">ZapPaintPro Business Report</div>

    <div class="period">
        <strong>Report Period:</strong>
        {{ $fromDate }} to {{ $toDate }}
    </div>

    <table class="summary">
        <tr>
            <td>
                Net Sales
                <strong>₹{{ number_format($netSales, 2) }}</strong>
            </td>

            <td>
                Gross Profit / Loss
                <strong class="{{ $grossProfit >= 0 ? 'profit' : 'loss' }}">
                    ₹{{ number_format($grossProfit, 2) }}
                </strong>
            </td>

            <td>
                Net Profit / Loss
                <strong class="{{ $netProfit >= 0 ? 'profit' : 'loss' }}">
                    ₹{{ number_format($netProfit, 2) }}
                </strong>
            </td>
        </tr>
    </table>

    <h3>Profit & Loss Statement</h3>

    <table class="data">
        <thead>
            <tr>
                <th style="width: 12%;">Sr. No.</th>
                <th>Particulars</th>
                <th class="amount" style="width: 30%;">Amount (₹)</th>
            </tr>
        </thead>

        <tbody>
            <tr>
                <td>1</td>
                <td>Total Sales (Taxable Amount)</td>
                <td class="amount">{{ number_format($salesAmount, 2) }}</td>
            </tr>

            <tr>
                <td>2</td>
                <td>Less: Sales Returns (Taxable Amount)</td>
                <td class="amount">{{ number_format($returnAmount, 2) }}</td>
            </tr>

            <tr class="total">
                <td>3</td>
                <td>Net Sales</td>
                <td class="amount">{{ number_format($netSales, 2) }}</td>
            </tr>

            <tr>
                <td>4</td>
                <td>Less: Cost of Goods Sold</td>
                <td class="amount">{{ number_format($costOfGoodsSold, 2) }}</td>
            </tr>

            <tr class="total">
                <td>5</td>
                <td>Gross Profit / Loss</td>
                <td class="amount {{ $grossProfit >= 0 ? 'profit' : 'loss' }}">
                    {{ number_format($grossProfit, 2) }}
                </td>
            </tr>

            <tr>
                <td>6</td>
                <td>Less: Operating Expenses</td>
                <td class="amount">{{ number_format($expenses, 2) }}</td>
            </tr>

            <tr class="total">
                <td>7</td>
                <td>Net Profit / Loss</td>
                <td class="amount {{ $netProfit >= 0 ? 'profit' : 'loss' }}">
                    {{ number_format($netProfit, 2) }}
                </td>
            </tr>
        </tbody>
    </table>

    <div class="footer">
        Generated on {{ now()->format('d-m-Y h:i A') }} | ZapPaintPro
    </div>

</body>
</html>
