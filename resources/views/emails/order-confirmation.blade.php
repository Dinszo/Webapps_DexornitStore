<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Confirmation</title>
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
            background-color: #4F46E5;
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
        .order-details {
            background-color: white;
            padding: 15px;
            margin: 15px 0;
            border-radius: 5px;
        }
        .item {
            padding: 10px 0;
            border-bottom: 1px solid #eee;
        }
        .item:last-child {
            border-bottom: none;
        }
        .total {
            font-size: 1.2em;
            font-weight: bold;
            margin-top: 15px;
            padding-top: 15px;
            border-top: 2px solid #4F46E5;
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
        <h1>Order Confirmation</h1>
    </div>
    
    <div class="content">
        <p>Dear {{ $order->user->name }},</p>
        
        <p>Thank you for your order! We have received your order and it is now being processed.</p>
        
        <div class="order-details">
            <h2>Order Details</h2>
            <p><strong>Order Number:</strong> {{ $order->order_number }}</p>
            <p><strong>Order Date:</strong> {{ $order->created_at->format('d M Y, H:i') }}</p>
            <p><strong>Status:</strong> {{ ucfirst($order->status) }}</p>
            
            <h3>Order Items</h3>
            @foreach($order->items as $item)
            <div class="item">
                <p><strong>{{ $item->variant->product->name }}</strong></p>
                <p>Variant: {{ $item->variant->name }}</p>
                <p>Quantity: {{ $item->quantity }} × Rp {{ number_format($item->price, 0, ',', '.') }}</p>
                <p>Subtotal: Rp {{ number_format($item->subtotal, 0, ',', '.') }}</p>
            </div>
            @endforeach
            
            <div class="total">
                <p>Total Amount: Rp {{ number_format($order->total_amount, 0, ',', '.') }}</p>
            </div>
        </div>
        
        <p>Please proceed to payment to complete your order. Your digital products will be delivered automatically after successful payment.</p>
        
        <p>If you have any questions, please don't hesitate to contact us.</p>
        
        <p>Best regards,<br>{{ config('app.name') }} Team</p>
    </div>
    
    <div class="footer">
        <p>&copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.</p>
    </div>
</body>
</html>
