<?php

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Order;
use App\Models\User;
use App\Http\Controllers\Customer\PaymentController;
use Illuminate\Http\Request;

echo "\n=== TESTING REAL PAYMENT FLOW ===\n\n";

// Get a pending order
$order = Order::where('status', 'pending')->with('payment')->first();

if (!$order) {
    echo "No pending orders found. Please create an order first.\n";
    exit(1);
}

echo "Testing order: {$order->order_number}\n";
echo "Current status: {$order->status}\n";
echo "Payment status: {$order->payment->status}\n\n";

// Authenticate as the order owner
$user = $order->user;
auth()->login($user);

echo "Authenticated as: {$user->name}\n\n";

// Create PaymentController instance
$controller = app(PaymentController::class);

try {
    echo "Calling PaymentController::confirm()...\n";
    
    // Call confirm method
    $response = $controller->confirm($order);
    
    echo "Response type: " . get_class($response) . "\n";
    
    if ($response instanceof \Illuminate\Http\RedirectResponse) {
        echo "Redirect to: " . $response->getTargetUrl() . "\n";
        echo "Session messages: " . json_encode(session()->all()) . "\n";
    }
    
    // Refresh order to see changes
    $order->refresh();
    echo "\nAfter confirm:\n";
    echo "  Order status: {$order->status}\n";
    echo "  Payment status: {$order->payment->status}\n";
    echo "  Delivery exists: " . ($order->delivery ? 'YES' : 'NO') . "\n";
    
} catch (\Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
    echo "Stack trace:\n" . $e->getTraceAsString() . "\n";
}
