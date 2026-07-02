<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Alert</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        .header {
            background-color: #EF4444;
            color: white;
            padding: 20px;
            text-align: center;
            border-radius: 5px 5px 0 0;
        }
        .content {
            background-color: #f9f9f9;
            padding: 20px;
            border: 1px solid #ddd;
        }
        .alert-details {
            background-color: white;
            padding: 15px;
            margin: 15px 0;
            border-radius: 5px;
            border-left: 4px solid #EF4444;
        }
        .info-row {
            padding: 8px 0;
            border-bottom: 1px solid #eee;
        }
        .info-row:last-child {
            border-bottom: none;
        }
        .alert-badge {
            background-color: #EF4444;
            color: white;
            padding: 5px 15px;
            border-radius: 15px;
            display: inline-block;
            font-size: 0.9em;
            margin: 10px 0;
        }
        .footer {
            text-align: center;
            margin-top: 20px;
            color: #666;
            font-size: 0.9em;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>🔔 Admin Alert</h1>
    </div>
    
    <div class="content">
        <div class="alert-badge">
            {{ strtoupper(str_replace('_', ' ', $type)) }}
        </div>
        
        <p>A new activity requires your attention.</p>
        
        <div class="alert-details">
            <h2>Alert Details</h2>
            
            @if($type === 'new_order')
                <div class="info-row">
                    <strong>Event:</strong> New Order Received
                </div>
                <div class="info-row">
                    <strong>Order Number:</strong> {{ $data['order_number'] ?? 'N/A' }}
                </div>
                <div class="info-row">
                    <strong>Customer:</strong> {{ $data['customer_name'] ?? 'N/A' }}
                </div>
                <div class="info-row">
                    <strong>Total Amount:</strong> Rp {{ number_format($data['total_amount'] ?? 0, 0, ',', '.') }}
                </div>
                <div class="info-row">
                    <strong>Time:</strong> {{ now()->format('d M Y, H:i') }}
                </div>
            @elseif($type === 'payment_success')
                <div class="info-row">
                    <strong>Event:</strong> Payment Received
                </div>
                <div class="info-row">
                    <strong>Order Number:</strong> {{ $data['order_number'] ?? 'N/A' }}
                </div>
                <div class="info-row">
                    <strong>Customer:</strong> {{ $data['customer_name'] ?? 'N/A' }}
                </div>
                <div class="info-row">
                    <strong>Amount:</strong> Rp {{ number_format($data['amount'] ?? 0, 0, ',', '.') }}
                </div>
                <div class="info-row">
                    <strong>Time:</strong> {{ now()->format('d M Y, H:i') }}
                </div>
            @else
                @foreach($data as $key => $value)
                    @if(!is_array($value) && !is_object($value))
                    <div class="info-row">
                        <strong>{{ ucwords(str_replace('_', ' ', $key)) }}:</strong> {{ $value }}
                    </div>
                    @endif
                @endforeach
            @endif
        </div>
        
        <p>Please log in to the admin panel to view more details and take any necessary actions.</p>
        
        <p>Best regards,<br>{{ config('app.name') }} System</p>
    </div>
    
    <div class="footer">
        <p>&copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.</p>
        <p style="font-size: 0.8em; color: #999;">This is an automated message. Please do not reply.</p>
    </div>
</body>
</html>
