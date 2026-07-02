<?php

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Order;
use App\Models\DigitalStock;

echo "\n=== RECENT ORDERS ===\n\n";

$orders = Order::with('payment', 'delivery')->latest()->take(5)->get();

foreach ($orders as $order) {
    echo "Order: {$order->order_number}\n";
    echo "  Status: {$order->status}\n";
    echo "  Payment: " . ($order->payment ? $order->payment->status : 'none') . "\n";
    echo "  Delivery: " . ($order->delivery ? 'YES' : 'NO') . "\n";
    
    if ($order->delivery) {
        $content = $order->delivery->getContentArray();
        echo "  Delivery items: " . count($content) . "\n";
    }
    
    echo "\n";
}

echo "=== STOCK STATUS ===\n\n";
echo "Available: " . DigitalStock::where('status', 'available')->count() . "\n";
echo "Reserved: " . DigitalStock::where('status', 'reserved')->count() . "\n";
echo "Sold: " . DigitalStock::where('status', 'sold')->count() . "\n";
