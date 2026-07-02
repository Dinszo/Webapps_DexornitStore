<?php

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;
use App\Models\ProductVariant;
use App\Services\OrderService;
use App\Services\PaymentService;
use App\Services\DeliveryService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

echo "\n=== COMPLETE PAYMENT TO DELIVERY FLOW TEST ===\n\n";

try {
    // 1. Get customer
    $customer = User::where('role', 'customer')->first();
    echo "1. Customer: {$customer->name}\n";
    
    // 2. Get a product variant with stock
    $variant = ProductVariant::whereHas('digitalStocks', function($q) {
        $q->where('status', 'available');
    })->with('product')->first();
    
    echo "2. Product: {$variant->product->name} - {$variant->name}\n";
    echo "   Price: Rp " . number_format($variant->price, 0, ',', '.') . "\n\n";
    
    // 3. Create order
    echo "3. Creating order...\n";
    $orderService = app(OrderService::class);
    $order = $orderService->createOrder($customer, [
        ['variant_id' => $variant->id, 'quantity' => 1]
    ]);
    echo "   ✅ Order created: {$order->order_number} (status: {$order->status})\n\n";
    
    // 4. Get payment
    $payment = $order->payment;
    echo "4. Payment: {$payment->status}\n\n";
    
    // 5. Process payment
    echo "5. Processing payment...\n";
    $paymentService = app(PaymentService::class);
    
    DB::beginTransaction();
    try {
        $paymentService->processPayment($payment);
        echo "   ✅ Payment processed\n";
        
        // Refresh to see changes
        $order->refresh();
        $payment->refresh();
        echo "   Order status: {$order->status}\n";
        echo "   Payment status: {$payment->status}\n\n";
        
        // 6. Fire event manually
        echo "6. Firing PaymentSuccessful event...\n";
        event(new \App\Events\PaymentSuccessful($payment));
        echo "   ✅ Event fired\n\n";
        
        DB::commit();
    } catch (\Exception $e) {
        DB::rollBack();
        throw $e;
    }
    
    // 7. Check delivery
    echo "7. Checking delivery...\n";
    sleep(2); // Wait for async processing
    $order->refresh();
    
    if ($order->delivery) {
        echo "   ✅ Delivery created!\n";
        echo "   Order status: {$order->status}\n";
        echo "   Delivered at: {$order->delivery->delivered_at}\n";
        
        $content = $order->delivery->getContentArray();
        echo "   Content items: " . count($content) . "\n";
        
        foreach ($content as $item) {
            echo "\n   Product: {$item['product_name']}\n";
            foreach ($item['digital_stocks'] as $stock) {
                echo "     - Account type: {$stock['account_type']}\n";
                if ($stock['account_type'] === 'credentials') {
                    echo "       Email: {$stock['email']}\n";
                    echo "       Password: {$stock['password']}\n";
                }
            }
        }
    } else {
        echo "   ❌ Delivery NOT created\n";
        echo "   Order status: {$order->status}\n";
    }
    
    echo "\n=== TEST COMPLETED ===\n\n";
    
} catch (\Exception $e) {
    echo "\n❌ ERROR: " . $e->getMessage() . "\n";
    echo "File: " . $e->getFile() . ":" . $e->getLine() . "\n";
}

// Check log
echo "\n=== LOG ENTRIES ===\n";
$logContent = file_get_contents('storage/logs/laravel.log');
if (trim($logContent)) {
    echo $logContent;
} else {
    echo "(No log entries)\n";
}
