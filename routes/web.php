<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProductController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;

// Test DB Connection Route (for debugging only)
Route::get('/test-db-connection', function () {
    try {
        DB::connection()->getPdo();
        $dbName = DB::connection()->getDatabaseName();
        
        $ordersCount = DB::table('orders')->count();
        $completedOrders = DB::table('orders')->where('status', 'completed')->count();
        $deliveriesCount = DB::table('deliveries')->count();
        
        return response()->json([
            'status' => 'success',
            'message' => 'Database connection successful',
            'database' => $dbName,
            'stats' => [
                'total_orders' => $ordersCount,
                'completed_orders' => $completedOrders,
                'deliveries' => $deliveriesCount,
            ],
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'status' => 'error',
            'message' => 'Database connection failed',
            'error' => $e->getMessage(),
        ], 500);
    }
});

// Redirect /install ke setup.php (standalone EZ installer)
Route::get('/install', function () {
    return redirect('/setup.php');
})->name('installer.index');

// Landing page routes (Public Catalog)
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/category/{slug}', [HomeController::class, 'filterByCategory'])->name('category.filter');
Route::get('/product/{id}', [HomeController::class, 'show'])->name('product.show');

// Backward compatibility redirects for old catalog routes (public)
Route::get('/customer/catalog', function () {
    return redirect()->route('home');
});
Route::get('/customer/catalog/category/{slug}', function ($slug) {
    return redirect()->route('category.filter', ['slug' => $slug]);
});
Route::get('/customer/catalog/product/{slug}', function ($slug) {
    return redirect()->route('product.show', ['id' => $slug]);
});

// Tools routes
Route::get('/tools', [\App\Http\Controllers\ToolsController::class, 'index'])->name('tools.index');
Route::get('/tools/a2f', [\App\Http\Controllers\ToolsController::class, 'a2f'])->name('tools.a2f');

// Legacy order redirects (canonical customer flow lives under /customer/orders)
Route::middleware(['auth', 'customer'])->prefix('order')->name('order.')->group(function () {
    Route::get('/create', function (\Illuminate\Http\Request $request) {
        return redirect()->route('customer.orders.create', array_filter([
            'product' => $request->query('product'),
        ]));
    })->name('create');

    Route::post('/checkout', function () {
        return redirect()->route('customer.orders.create')
            ->with('error', 'Alur checkout lama sudah dinonaktifkan. Silakan buat pesanan dari halaman customer.');
    })->name('checkout');

    Route::post('/store', function () {
        return redirect()->route('customer.orders.create')
            ->with('error', 'Alur pemesanan lama sudah dinonaktifkan. Silakan buat pesanan dari halaman customer.');
    })->name('store');

    Route::get('/payment/{orderNumber}', function ($orderNumber) {
        $order = \App\Models\Order::where('order_number', $orderNumber)->firstOrFail();

        abort_unless($order->user_id === auth()->id(), 403);

        return redirect()->route('customer.payment.show', $order);
    })->name('payment');

    Route::post('/payment/{orderNumber}/confirm', function ($orderNumber) {
        $order = \App\Models\Order::where('order_number', $orderNumber)->firstOrFail();

        abort_unless($order->user_id === auth()->id(), 403);

        return redirect()->route('customer.payment.show', $order)
            ->with('error', 'Konfirmasi pembayaran dilakukan dari halaman pembayaran customer.');
    })->name('payment.confirm');

    Route::get('/{orderNumber}', function ($orderNumber) {
        return redirect()->route('customer.orders.show', $orderNumber);
    })->name('show');
});

// Customer authentication routes
Route::prefix('customer')->name('customer.')->group(function () {
    // Guest routes (unauthenticated)
    Route::middleware('guest')->group(function () {
        Route::get('/register', [\App\Http\Controllers\Customer\CustomerAuthController::class, 'showRegistrationForm'])->name('register');
        Route::post('/register', [\App\Http\Controllers\Customer\CustomerAuthController::class, 'register']);
    });

    // Authenticated customer routes - protected by customer middleware
    Route::middleware(['auth', 'customer'])->group(function () {
        
        // Customer Dashboard
        Route::get('/dashboard', [\App\Http\Controllers\Customer\CustomerDashboardController::class, 'index'])->name('dashboard');
        
        // Order routes
        Route::get('/orders/create', [\App\Http\Controllers\Customer\CustomerOrderController::class, 'create'])->name('orders.create');
        Route::post('/orders/checkout', [\App\Http\Controllers\Customer\CustomerOrderController::class, 'checkout'])->name('orders.checkout');
        Route::post('/orders', [\App\Http\Controllers\Customer\CustomerOrderController::class, 'store'])->name('orders.store');
        Route::get('/orders', [\App\Http\Controllers\Customer\CustomerOrderController::class, 'index'])->name('orders.index');
        Route::get('/orders/{orderNumber}', [\App\Http\Controllers\Customer\CustomerOrderController::class, 'show'])->name('orders.show');

        // Payment routes
        Route::get('/payment/{order}', [\App\Http\Controllers\Customer\PaymentController::class, 'show'])->name('payment.show');
        Route::post('/payment/{order}/confirm', [\App\Http\Controllers\Customer\PaymentController::class, 'confirm'])->name('payment.confirm');
        
        // Account management routes
        Route::get('/account', [\App\Http\Controllers\Customer\CustomerAccountController::class, 'show'])->name('account.show');
        Route::patch('/account', [\App\Http\Controllers\Customer\CustomerAccountController::class, 'update'])->name('account.update');
        Route::post('/account/change-password', [\App\Http\Controllers\Customer\CustomerAccountController::class, 'changePassword'])->name('account.change-password');
    });
});

// Admin routes - protected by auth and admin middleware
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Categories
    Route::resource('categories', \App\Http\Controllers\Admin\CategoryController::class);
    
    // Products
    Route::resource('products', ProductController::class);
    Route::post('/products/{id}/restore', [ProductController::class, 'restore'])->name('products.restore');
    Route::post('/products/{id}/toggle-status', [ProductController::class, 'toggleStatus'])->name('products.toggleStatus');
    
    // Social Media — simple preset management
    Route::get('/social-media', [\App\Http\Controllers\Admin\SocialMediaController::class, 'index'])->name('social-media.index');
    Route::post('/social-media', [\App\Http\Controllers\Admin\SocialMediaController::class, 'updateAll'])->name('social-media.updateAll');
    Route::post('/social-media/{platform}/toggle', [\App\Http\Controllers\Admin\SocialMediaController::class, 'toggle'])->name('social-media.toggle');

    
    // Digital Stock Management (New - Textarea Editable)
    Route::get('/stock', [\App\Http\Controllers\Admin\StockController::class, 'index'])->name('stock.index');
    Route::get('/stock/{variantId}/edit', [\App\Http\Controllers\Admin\StockController::class, 'edit'])->name('stock.edit');
    Route::post('/stock/{variantId}/sync', [\App\Http\Controllers\Admin\StockController::class, 'sync'])->name('stock.sync');
    
    // Stock API (for AJAX operations)
    Route::prefix('stocks')->name('stocks.')->group(function () {
        Route::get('/variant/{variantId}', [\App\Http\Controllers\Admin\StockController::class, 'getStocks'])->name('variant.get');
        Route::post('/variant/{variantId}', [\App\Http\Controllers\Admin\StockController::class, 'store'])->name('variant.store');
        Route::patch('/{stockId}', [\App\Http\Controllers\Admin\StockController::class, 'update'])->name('update');
        Route::delete('/{stockId}', [\App\Http\Controllers\Admin\StockController::class, 'destroy'])->name('destroy');
        Route::post('/variant/{variantId}/bulk', [\App\Http\Controllers\Admin\StockController::class, 'bulkImport'])->name('variant.bulk');
        Route::post('/parse', [\App\Http\Controllers\Admin\StockController::class, 'parsePreview'])->name('parse');
    });
    
    // Order Management
    Route::get('/orders', [\App\Http\Controllers\Admin\AdminOrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [\App\Http\Controllers\Admin\AdminOrderController::class, 'show'])->name('orders.show');
    Route::patch('/orders/{order}/status', [\App\Http\Controllers\Admin\AdminOrderController::class, 'updateStatus'])->name('orders.update-status');
    Route::post('/orders/{order}/resend', [\App\Http\Controllers\Admin\AdminOrderController::class, 'resendDelivery'])->name('orders.resend-delivery');
    
    // Payment Management
    Route::get('/payments', [\App\Http\Controllers\Admin\AdminPaymentController::class, 'index'])->name('payments.index');
    Route::get('/payments/export', [\App\Http\Controllers\Admin\AdminPaymentController::class, 'export'])->name('payments.export');
    Route::get('/payments/{payment}', [\App\Http\Controllers\Admin\AdminPaymentController::class, 'show'])->name('payments.show');
    
    // Report Management
    Route::get('/reports', [\App\Http\Controllers\Admin\AdminReportController::class, 'index'])->name('reports.index');
    Route::post('/reports/generate', [\App\Http\Controllers\Admin\AdminReportController::class, 'generate'])->name('reports.generate');
    Route::post('/reports/export/pdf', [\App\Http\Controllers\Admin\AdminReportController::class, 'exportPdf'])->name('reports.export.pdf');
    Route::post('/reports/export/excel', [\App\Http\Controllers\Admin\AdminReportController::class, 'exportExcel'])->name('reports.export.excel');
    
    // Customer Management
    Route::get('/customers', [\App\Http\Controllers\Admin\AdminCustomerController::class, 'index'])->name('customers.index');
    Route::get('/customers/{customer}', [\App\Http\Controllers\Admin\AdminCustomerController::class, 'show'])->name('customers.show');
    Route::patch('/customers/{customer}/toggle-status', [\App\Http\Controllers\Admin\AdminCustomerController::class, 'toggleStatus'])->name('customers.toggle-status');
    
    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
