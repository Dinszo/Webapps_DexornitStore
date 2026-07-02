<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Sales Report</title>
    <style>
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 12px;
            color: #333;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #333;
            padding-bottom: 10px;
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
            color: #2c3e50;
        }
        .header p {
            margin: 5px 0 0 0;
            color: #7f8c8d;
        }
        .summary {
            margin-bottom: 30px;
            background-color: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
        }
        .summary h2 {
            margin-top: 0;
            font-size: 18px;
            color: #2c3e50;
            border-bottom: 1px solid #dee2e6;
            padding-bottom: 10px;
        }
        .summary-grid {
            display: table;
            width: 100%;
        }
        .summary-item {
            display: table-row;
        }
        .summary-label {
            display: table-cell;
            font-weight: bold;
            padding: 8px 0;
            width: 40%;
        }
        .summary-value {
            display: table-cell;
            padding: 8px 0;
        }
        .section {
            margin-bottom: 30px;
        }
        .section h2 {
            font-size: 18px;
            color: #2c3e50;
            border-bottom: 1px solid #dee2e6;
            padding-bottom: 10px;
            margin-bottom: 15px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        table thead {
            background-color: #2c3e50;
            color: white;
        }
        table th {
            padding: 10px;
            text-align: left;
            font-weight: bold;
        }
        table td {
            padding: 8px 10px;
            border-bottom: 1px solid #dee2e6;
        }
        table tbody tr:nth-child(even) {
            background-color: #f8f9fa;
        }
        .text-right {
            text-align: right;
        }
        .footer {
            margin-top: 50px;
            text-align: center;
            font-size: 10px;
            color: #7f8c8d;
            border-top: 1px solid #dee2e6;
            padding-top: 10px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Sales Report</h1>
        <p>{{ $data['start_date'] }} to {{ $data['end_date'] }}</p>
    </div>

    <div class="summary">
        <h2>Summary</h2>
        <div class="summary-grid">
            <div class="summary-item">
                <span class="summary-label">Report Period:</span>
                <span class="summary-value">{{ $data['start_date'] }} to {{ $data['end_date'] }}</span>
            </div>
            <div class="summary-item">
                <span class="summary-label">Total Orders:</span>
                <span class="summary-value">{{ number_format($data['total_orders']) }}</span>
            </div>
            <div class="summary-item">
                <span class="summary-label">Total Revenue:</span>
                <span class="summary-value">Rp {{ number_format($data['total_revenue'], 2, ',', '.') }}</span>
            </div>
            <div class="summary-item">
                <span class="summary-label">Average Order Value:</span>
                <span class="summary-value">Rp {{ number_format($data['average_order_value'], 2, ',', '.') }}</span>
            </div>
        </div>
    </div>

    <div class="section">
        <h2>Product Breakdown</h2>
        @if(count($data['product_breakdown']) > 0)
            <table>
                <thead>
                    <tr>
                        <th>Product Name</th>
                        <th class="text-right">Units Sold</th>
                        <th class="text-right">Revenue</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($data['product_breakdown'] as $product)
                        <tr>
                            <td>{{ $product['product_name'] }}</td>
                            <td class="text-right">{{ number_format($product['units_sold']) }}</td>
                            <td class="text-right">Rp {{ number_format($product['revenue'], 2, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <p>No product sales data available for this period.</p>
        @endif
    </div>

    <div class="section">
        <h2>Payment Method Breakdown</h2>
        @if(count($data['payment_method_breakdown']) > 0)
            <table>
                <thead>
                    <tr>
                        <th>Payment Method</th>
                        <th class="text-right">Total Orders</th>
                        <th class="text-right">Total Revenue</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($data['payment_method_breakdown'] as $method)
                        <tr>
                            <td>{{ strtoupper(str_replace('_', ' ', $method['payment_method'])) }}</td>
                            <td class="text-right">{{ number_format($method['total_orders']) }}</td>
                            <td class="text-right">Rp {{ number_format($method['total_revenue'], 2, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <p>No payment method data available for this period.</p>
        @endif
    </div>

    <div class="footer">
        <p>Generated on {{ now()->format('Y-m-d H:i:s') }} | WebApps-Dexornit</p>
    </div>
</body>
</html>
