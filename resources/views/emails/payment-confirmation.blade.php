<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Confirmation</title>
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
            background-color: #10B981;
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
        .payment-details {
            background-color: white;
            padding: 15px;
            margin: 15px 0;
            border-radius: 5px;
        }
        .success-badge {
            background-color: #10B981;
            color: white;
            padding: 10px 20px;
            border-radius: 20px;
            display: inline-block;
            margin: 15px 0;
        }
        .item {
            padding: 10px 0;
            border-bottom: 1px solid #eee;
        }
        .item:last-child {
            border-bottom: none;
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
        <h1>✓ Payment Confirmed</h1>
    </div>
    
    <div class="content">
        <p>Dear {{ $payment->order->user->name }},</p>
        
        <p>Great news! Your payment has been successfully received and confirmed.</p>
        
        <div class="success-badge">
            ✓ Payment Successful
        </div>
        
        <div class="payment-details">
            <h2>Payment Details</h2>
            <p><strong>Order Number:</strong> {{ $payment->order->order_number }}</p>
            <p><strong>Payment Date:</strong> {{ $payment->paid_at->format('d M Y, H:i') }}</p>
            <p><strong>Payment Method:</strong> {{ strtoupper(str_replace('_', ' ', $payment->payment_method)) }}</p>
            <p><strong>Amount Paid:</strong> Rp {{ number_format($payment->amount, 0, ',', '.') }}</p>
            <p><strong>Status:</strong> <span style="color: #10B981;">{{ ucfirst($payment->status) }}</span></p>
            
            <h3>Order Items</h3>
            @foreach($payment->order->items as $item)
            <div class="item">
                <p><strong>{{ $item->variant->product->name }}</strong></p>
                <p>Variant: {{ $item->variant->name }}</p>
                <p>Quantity: {{ $item->quantity }}</p>
            </div>
            @endforeach
        </div>
        
        <p>Your digital products are now being processed and will be delivered to you shortly.</p>
        
        <p>Thank you for your purchase!</p>
        
        <p>Best regards,<br>{{ config('app.name') }} Team</p>
    </div>
    
    <div class="footer">
        <p>&copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.</p>
    </div>
</body>
</html>
