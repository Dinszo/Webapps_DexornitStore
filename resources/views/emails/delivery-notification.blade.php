<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Digital Products Delivery</title>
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
            background-color: #8B5CF6;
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
        .delivery-details {
            background-color: white;
            padding: 15px;
            margin: 15px 0;
            border-radius: 5px;
        }
        .digital-content {
            background-color: #F3F4F6;
            padding: 15px;
            margin: 10px 0;
            border-radius: 5px;
            border-left: 4px solid #8B5CF6;
        }
        .product-item {
            margin: 15px 0;
            padding: 15px;
            background-color: white;
            border-radius: 5px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }
        .code-box {
            background-color: #1F2937;
            color: #10B981;
            padding: 10px 15px;
            border-radius: 5px;
            font-family: 'Courier New', monospace;
            font-size: 1.1em;
            margin: 10px 0;
            word-break: break-all;
        }
        .download-link {
            display: inline-block;
            background-color: #8B5CF6;
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 5px;
            margin: 10px 0;
        }
        .warning {
            background-color: #FEF3C7;
            padding: 15px;
            border-left: 4px solid #F59E0B;
            margin: 15px 0;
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
        <h1>🎉 Your Digital Products</h1>
    </div>
    
    <div class="content">
        <p>Dear {{ $delivery->order->user->name }},</p>
        
        <p>Congratulations! Your order has been completed and your digital products are now ready.</p>
        
        <div class="delivery-details">
            <h2>Delivery Information</h2>
            <p><strong>Order Number:</strong> {{ $delivery->order->order_number }}</p>
            <p><strong>Delivered At:</strong> {{ $delivery->delivered_at->format('d M Y, H:i') }}</p>
            
            <h3>Your Digital Products</h3>
            
            @foreach($delivery->getContentArray() as $item)
            <div class="product-item">
                <h4>{{ $item['product_name'] ?? 'Digital Product' }}</h4>
                <p><strong>Variant:</strong> {{ $item['variant_name'] ?? 'Standard' }}</p>
                <p><strong>Quantity:</strong> {{ $item['quantity'] ?? 1 }}</p>
                
                @foreach($item['digital_stocks'] as $stock)
                    @if($stock['account_type'] === 'credentials')
                        <div class="digital-content">
                            <p><strong>Account Credentials #{{ $loop->iteration }}:</strong></p>
                            <p><strong>Email:</strong></p>
                            <div class="code-box">{{ $stock['email'] }}</div>
                            <p><strong>Password:</strong></p>
                            <div class="code-box">{{ $stock['password'] }}</div>
                            @if(!empty($stock['notes']))
                                <p><strong>Notes:</strong> {{ $stock['notes'] }}</p>
                            @endif
                        </div>
                    @elseif($stock['account_type'] === 'license')
                        <div class="digital-content">
                            <p><strong>License Key #{{ $loop->iteration }}:</strong></p>
                            <div class="code-box">{{ $stock['license_code'] }}</div>
                            @if(!empty($stock['notes']))
                                <p><strong>Notes:</strong> {{ $stock['notes'] }}</p>
                            @endif
                        </div>
                    @else
                        <div class="digital-content">
                            <p><em>Digital content will be delivered separately</em></p>
                        </div>
                    @endif
                @endforeach
            </div>
            @endforeach
        </div>
        
        <div class="warning">
            <p><strong>⚠️ Important:</strong></p>
            <ul>
                <li>Please save this email for your records</li>
                <li>Keep your credentials and license keys secure - do not share them</li>
                <li>Change passwords immediately after first login (for account-based products)</li>
                <li>You can also access your products from your order history</li>
            </ul>
        </div>
        
        <p>If you have any questions or need assistance, please don't hesitate to contact our support team.</p>
        
        <p>Thank you for your purchase!</p>
        
        <p>Best regards,<br>{{ config('app.name') }} Team</p>
    </div>
    
    <div class="footer">
        <p>&copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.</p>
    </div>
</body>
</html>
