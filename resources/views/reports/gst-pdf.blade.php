
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>GST Report</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #222;
        }
        h2, h3 { margin-bottom: 8px; }
        .header {
            text-align: center;
            border-bottom: 2px solid #333;
            padding-bottom: 12px;
            margin-bottom: 18px;
        }
        .period {
            text-align: center;
            margin-bottom: 18px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th, td {
            border: 1px solid #ccc;
            padding: 8px;
            text-align: left;
        }
        th { background: #eee; }
        .total { font-weight: bold; }
        .footer {
            text-align: right;
            font-size: 9px;
            margin-top: 20px;
        }
    </style>
</head>
<body>

<div class="header">
    <h2>GST REPORT</h2>
    <p>Goods and Services Tax Summary</p>
</div>

<div class="period">
    Report Period:
    {{ \Carbon\Carbon::parse($fromDate)->format('d-m-Y') }}
    to
    {{ \Carbon\Carbon::parse($toDate)->format('d-m-Y') }}
</div>

<h3>GST Collected on Sales</h3>
<table>
    <tr>
        <th>Taxable Sales</th>
        <th>CGST</th>
        <th>SGST</th>
        <th>IGST</th>
        <th>Total GST</th>
    </tr>
    <tr>
        <td>₹{{ number_format($totalSales, 2) }}</td>
        <td>₹{{ number_format($cgst, 2) }}</td>
        <td>₹{{ number_format($sgst, 2) }}</td>
        <td>₹{{ number_format($igst, 2) }}</td>
        <td>₹{{ number_format($totalGST, 2) }}</td>
    </tr>
</table>

<h3>GST on Sales Returns</h3>
<table>
    <tr>
        <th>Return CGST</th>
        <th>Return SGST</th>
        <th>Return IGST</th>
        <th>Total Return GST</th>
    </tr>
    <tr>
        <td>₹{{ number_format($returnCGST, 2) }}</td>
        <td>₹{{ number_format($returnSGST, 2) }}</td>
        <td>₹{{ number_format($returnIGST, 2) }}</td>
        <td>₹{{ number_format($returnGST, 2) }}</td>
    </tr>
</table>

<h3>Net GST Summary</h3>
<table>
    <tr>
        <th>Description</th>
        <th>Amount</th>
    </tr>
    <tr>
        <td>Total GST Collected</td>
        <td>₹{{ number_format($totalGST, 2) }}</td>
    </tr>
    <tr>
        <td>GST on Returns</td>
        <td>₹{{ number_format($returnGST, 2) }}</td>
    </tr>
    <tr class="total">
        <td>Net GST</td>
        <td>₹{{ number_format($totalGST - $returnGST, 2) }}</td>
    </tr>
</table>

<div class="footer">
    Generated on: {{ now()->format('d-m-Y h:i A') }}
</div>

</body>
</html>
