<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    protected \App\Services\OrderService $orderService;

    public function __construct(\App\Services\OrderService $orderService)
    {
        $this->orderService = $orderService;
    }

    /**
     * Show order creation page (Step 1: Pilih Produk)
     */
    public function create(Request $request)
    {
        // Load all active products with variants
        $products = Product::with(['variants.digitalStocks'])
        ->where('status', true)
        ->whereNull('deleted_at')
        ->get()
        ->map(function ($product) {
            return [
                'id' => $product->id,
                'name' => $product->name,
                'emoji' => $product->emoji,
                'logo' => $product->logo_path ? asset('storage/' . $product->logo_path) : null,
                'description' => $product->short_description,
                'variants' => $product->variants->map(function ($variant) {
                    return [
                        'id' => $variant->id,
                        'variant_name' => $variant->variant_name,
                        'price' => $variant->price,
                        'available_stock_count' => $variant->available_stock,
                    ];
                }),
            ];
        });

        return view('order.create', compact('products'));
    }

    /**
     * Show checkout/review page (Step 2: Checkout)
     */
    public function checkout(Request $request)
    {
        try {
            \Log::info('Checkout request received', ['items' => $request->items, 'user_id' => auth()->id()]);
            
            // Get order data from form submission (Step 1)
            $request->validate([
                'items' => 'required|array|min:1',
                'items.*.variant_id' => 'required|exists:product_variants,id',
                'items.*.quantity' => 'required|integer|min:1',
            ]);

            // Build order data
            $orderData = [
                'items' => [],
                'total_amount' => 0,
            ];

            foreach ($request->items as $item) {
                $variant = \App\Models\ProductVariant::with('product')->findOrFail($item['variant_id']);
                $quantity = (int) $item['quantity'];
                
                // Check stock availability
                if (!$variant->hasAvailableStock($quantity)) {
                    \Log::warning('Insufficient stock', ['variant_id' => $variant->id, 'requested' => $quantity, 'available' => $variant->available_stock]);
                    return back()->with('error', "Stok tidak cukup untuk {$variant->product->name} - {$variant->variant_name}. Stok tersedia: {$variant->available_stock}")->withInput();
                }
                
                $subtotal = $variant->price * $quantity;

                $orderData['items'][] = [
                    'product_id' => $variant->product_id,
                    'variant_id' => $variant->id,
                    'product_name' => $variant->product->name,
                    'variant_name' => $variant->variant_name,
                    'emoji' => $variant->product->emoji,
                    'quantity' => $quantity,
                    'price' => $variant->price,
                    'subtotal' => $subtotal,
                ];

                $orderData['total_amount'] += $subtotal;
            }

            // Store in session for checkout page
            session(['order_data' => $orderData]);
            
            \Log::info('Checkout successful', ['order_data' => $orderData]);

            return view('order.checkout', compact('orderData'));
            
        } catch (\Illuminate\Validation\ValidationException $e) {
            \Log::error('Checkout validation error', ['errors' => $e->errors()]);
            return back()->with('error', 'Data pesanan tidak valid. Silakan coba lagi.')->withInput();
        } catch (\Exception $e) {
            \Log::error('Checkout error: ' . $e->getMessage(), ['trace' => $e->getTraceAsString()]);
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Process order creation and redirect to payment (Step 2.5: Create Order)
     */
    public function store(Request $request)
    {
        try {
            \Log::info('Store order request received', ['items' => $request->items, 'user_id' => auth()->id()]);
            
            $request->validate([
                'items' => 'required|array|min:1',
                'items.*.variant_id' => 'required|exists:product_variants,id',
                'items.*.quantity' => 'required|integer|min:1',
            ]);

            // Use OrderService to create order with stock reservation
            $order = $this->orderService->createOrder(Auth::user(), $request->items);

            \Log::info('Order created successfully', ['order_number' => $order->order_number, 'total' => $order->total_amount]);

            // Clear session data
            session()->forget('order_data');

            // Redirect to payment page (Step 3)
            return redirect()->route('order.payment', ['orderNumber' => $order->order_number])
                ->with('success', 'Pesanan berhasil dibuat! Silakan lakukan pembayaran.');
            
        } catch (\Illuminate\Validation\ValidationException $e) {
            \Log::error('Store order validation error', ['errors' => $e->errors()]);
            return back()->with('error', 'Data pesanan tidak valid. Silakan periksa kembali.')->withInput();
        } catch (\Exception $e) {
            \Log::error('Store order error: ' . $e->getMessage());
            return back()->with('error', 'Gagal membuat pesanan: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Show payment page (Step 3: Pembayaran)
     */
    public function payment($orderNumber)
    {
        $order = Order::where('order_number', $orderNumber)
            ->with(['items.productVariant.product', 'payment'])
            ->firstOrFail();

        // Check authorization
        if ($order->user_id !== Auth::id()) {
            abort(403, 'Unauthorized');
        }

        return view('order.payment', compact('order'));
    }

    /**
     * Confirm payment (Step 3.5: User clicked "Sudah Bayar")
     */
    public function confirmPayment(Request $request, $orderNumber)
    {
        $order = Order::where('order_number', $orderNumber)
            ->with('payment')
            ->firstOrFail();

        // Check authorization
        if ($order->user_id !== Auth::id()) {
            abort(403, 'Unauthorized');
        }

        DB::beginTransaction();
        try {
            // Update payment status to 'success' (not 'paid')
            $order->payment->update([
                'status' => 'success',
                'paid_at' => now(),
            ]);

            // Update order status to 'paid'
            $order->update(['status' => 'paid']);

            // Trigger auto-delivery event
            event(new \App\Events\PaymentSuccessful($order->payment));

            DB::commit();
            
            \Log::info('Payment confirmed successfully', ['order_number' => $order->order_number]);

            return redirect()->route('order.show', ['orderNumber' => $order->order_number])
                ->with('success', 'Pembayaran berhasil dikonfirmasi! Produk digital akan segera dikirim.');

        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Payment confirmation failed', ['error' => $e->getMessage(), 'order_number' => $orderNumber]);
            return back()->with('error', 'Gagal mengkonfirmasi pembayaran: ' . $e->getMessage());
        }
    }

    /**
     * Show order detail with delivered items (Step 4: Pesanan)
     */
    public function show($orderNumber)
    {
        $order = Order::where('order_number', $orderNumber)
            ->with([
                'items.productVariant.product',
                'payment',
                'delivery.deliveryItems.digitalStock'
            ])
            ->firstOrFail();

        // Check authorization
        if ($order->user_id !== Auth::id()) {
            abort(403, 'Unauthorized');
        }

        return view('order.show', compact('order'));
    }
}
