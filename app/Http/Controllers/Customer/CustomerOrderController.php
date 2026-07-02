<?php

namespace App\Http\Controllers\Customer;

use App\Events\OrderCreated;
use App\Http\Controllers\Controller;
use App\Http\Requests\Customer\CreateOrderRequest;
use App\Models\DigitalStock;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Services\OrderService;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class CustomerOrderController extends Controller
{
    public function __construct(
        protected OrderService $orderService
    ) {}

    /**
     * Step 1: Menampilkan halaman pilih produk.
     * UI dibuat seperti flow OrderController lama, tetapi route tetap customer.orders.*.
     */
    public function create(Request $request)
    {
        $selectedProductId = $request->query('product');

        $products = Product::with(['category', 'variants.digitalStocks', 'images'])
            ->where('status', true)
            ->whereNull('deleted_at')
            ->whereHas('category', function ($query) {
                $query->where('status', true);
            })
            ->orderBy('name')
            ->get()
            ->map(function (Product $product) {
                return [
                    'id' => $product->id,
                    'name' => $product->name,
                    'emoji' => $product->emoji,
                    'logo' => $product->logo_path ? asset('storage/' . $product->logo_path) : null,
                    'description' => $product->short_description,
                    'category' => $product->category?->name,
                    'variants' => $product->variants->map(function ($variant) {
                        return [
                            'id' => $variant->id,
                            'variant_name' => $variant->variant_name,
                            'price' => (float) $variant->price,
                            'available_stock_count' => (int) $variant->available_stock,
                        ];
                    })->values(),
                ];
            })
            ->values();

        if ($selectedProductId && !$products->contains('id', (int) $selectedProductId)) {
            $selectedProductId = null;
        }

        return view('customer.orders.create', compact('products', 'selectedProductId'));
    }

    /**
     * Step 2: Menampilkan halaman review / checkout.
     */
    public function checkout(Request $request)
    {
        try {
            $validated = $request->validate([
                'items' => ['required', 'array', 'min:1'],
                'items.*.variant_id' => ['required', 'exists:product_variants,id'],
                'items.*.quantity' => ['required', 'integer', 'min:1'],
            ], [
                'items.required' => 'Tidak ada item dalam pesanan.',
                'items.min' => 'Pesanan harus memiliki minimal 1 item.',
                'items.*.variant_id.required' => 'Varian produk harus dipilih.',
                'items.*.variant_id.exists' => 'Varian produk tidak valid.',
                'items.*.quantity.required' => 'Jumlah produk harus diisi.',
                'items.*.quantity.integer' => 'Jumlah produk harus berupa angka.',
                'items.*.quantity.min' => 'Jumlah produk minimal 1.',
            ]);

            $items = $this->normalizeItems($validated['items']);

            if (empty($items)) {
                return back()
                    ->withInput()
                    ->with('error', 'Pesanan harus memiliki minimal 1 item yang valid.');
            }

            $orderData = [
                'items' => [],
                'total_amount' => 0,
            ];

            foreach ($items as $item) {
                $variant = ProductVariant::with('product')->findOrFail($item['variant_id']);
                $quantity = (int) $item['quantity'];
                $availableStock = (int) $variant->available_stock;

                if ($quantity > $availableStock) {
                    return back()
                        ->withInput()
                        ->with('error', "Stok tidak cukup untuk {$variant->product?->name} - {$variant->variant_name}. Diminta {$quantity}, tersedia {$availableStock}.");
                }

                $price = (float) $variant->price;
                $subtotal = $price * $quantity;

                $orderData['items'][] = [
                    'product_id' => $variant->product_id,
                    'variant_id' => $variant->id,
                    'product_name' => $variant->product?->name ?? 'Produk Digital',
                    'variant_name' => $variant->variant_name,
                    'emoji' => $variant->product?->emoji ?? '🎁',
                    'quantity' => $quantity,
                    'price' => $price,
                    'subtotal' => $subtotal,
                    'available_stock' => $availableStock,
                ];

                $orderData['total_amount'] += $subtotal;
            }

            session(['order_data' => $orderData]);

            return view('customer.orders.checkout', compact('orderData'));
        } catch (\Exception $e) {
            Log::error('Customer checkout failed', [
                'user_id' => auth()->id(),
                'error' => $e->getMessage(),
            ]);

            return back()
                ->withInput()
                ->with('error', 'Gagal memproses checkout: ' . $e->getMessage());
        }
    }

    /**
     * Step 3: Membuat order, reserve stok, buat payment pending, lalu redirect ke pembayaran.
     */
    public function store(CreateOrderRequest $request)
    {
        try {
            $items = $this->normalizeItems($request->validated('items'));

            if (empty($items)) {
                return redirect()
                    ->route('customer.orders.create')
                    ->with('error', 'Pesanan harus memiliki minimal 1 item.');
            }

            $order = $this->orderService->createOrder(auth()->user(), $items);

            event(new OrderCreated($order));

            session()->forget('order_data');

            return redirect()
                ->route('customer.payment.show', $order)
                ->with('success', 'Pesanan berhasil dibuat. Silakan lanjutkan pembayaran.');
        } catch (\Exception $e) {
            Log::error('Customer order creation failed', [
                'user_id' => auth()->id(),
                'error' => $e->getMessage(),
            ]);

            return back()
                ->withInput()
                ->with('error', 'Gagal membuat pesanan: ' . $e->getMessage());
        }
    }

    /**
     * Menampilkan riwayat pesanan customer.
     */
    public function index(Request $request)
    {
        $status = $request->query('status');
        $search = $request->query('search');

        $orders = $this->orderService->getCustomerOrders(auth()->user(), $status, $search);

        return view('customer.orders.index', compact('orders', 'status', 'search'));
    }

    /**
     * Menampilkan detail pesanan customer.
     */
    public function show(string $orderNumber)
    {
        try {
            $order = $this->orderService->getOrderDetails($orderNumber);

            abort_unless($order->user_id === auth()->id(), 403, 'Unauthorized access to order');

            $order->loadMissing([
                'items.digitalStocks',
                'items.variant.product',
                'payment',
                'delivery',
            ]);

            $deliveryContent = $this->buildDeliveryContent($order);

            return view('customer.orders.show', compact('order', 'deliveryContent'));
        } catch (ModelNotFoundException $e) {
            return redirect()
                ->route('customer.orders.index')
                ->with('error', 'Order tidak ditemukan.');
        }
    }

    /**
     * Menggabungkan item dengan varian yang sama.
     * Ini mencegah customer memilih varian sama di beberapa baris lalu validasi stok jadi kacau.
     */
    private function normalizeItems(array $items): array
    {
        $normalized = [];

        foreach ($items as $item) {
            if (!isset($item['variant_id'], $item['quantity'])) {
                continue;
            }

            $variantId = (int) $item['variant_id'];
            $quantity = (int) $item['quantity'];

            if ($variantId <= 0 || $quantity <= 0) {
                continue;
            }

            if (!isset($normalized[$variantId])) {
                $normalized[$variantId] = [
                    'variant_id' => $variantId,
                    'quantity' => 0,
                ];
            }

            $normalized[$variantId]['quantity'] += $quantity;
        }

        return array_values($normalized);
    }

    /**
     * Menyiapkan data produk digital agar aman ditampilkan di detail order.
     */
    private function buildDeliveryContent($order): array
    {
        $rawDeliveryContent = $order->delivery?->delivery_content ?? [];

        if (is_string($rawDeliveryContent)) {
            $decoded = json_decode($rawDeliveryContent, true);
            $rawDeliveryContent = is_array($decoded) ? $decoded : [];
        }

        $normalized = [];

        foreach ($order->items as $item) {
            $deliveryItem = $this->findDeliveryItemForOrderItem($rawDeliveryContent, $item->id);

            $digitalStocks = $deliveryItem['digital_stocks'] ?? [];

            if (!is_array($digitalStocks) || count($digitalStocks) === 0) {
                $digitalStocks = $item->digitalStocks
                    ->filter(function (DigitalStock $stock) {
                        return in_array($stock->status, ['reserved', 'sold'], true);
                    })
                    ->map(function (DigitalStock $stock) {
                        return $this->formatDigitalStock($stock);
                    })
                    ->values()
                    ->toArray();
            } else {
                $digitalStocks = collect($digitalStocks)
                    ->map(function ($stock) {
                        return $this->normalizeStockArray(is_array($stock) ? $stock : []);
                    })
                    ->values()
                    ->toArray();
            }

            $normalized[] = [
                'order_item_id' => $item->id,
                'product_name' => $deliveryItem['product_name'] ?? $item->product_name ?? $item->variant?->product?->name ?? 'Produk Digital',
                'variant_name' => $deliveryItem['variant_name'] ?? $item->variant_name ?? $item->variant?->variant_name ?? 'Varian',
                'quantity' => (int) ($deliveryItem['quantity'] ?? $item->quantity ?? 1),
                'digital_stocks' => $digitalStocks,
            ];
        }

        return $normalized;
    }

    private function findDeliveryItemForOrderItem(array $deliveryContent, int $orderItemId): array
    {
        foreach ($deliveryContent as $deliveryItem) {
            if (!is_array($deliveryItem)) {
                continue;
            }

            if ((int) ($deliveryItem['order_item_id'] ?? 0) === $orderItemId) {
                return $deliveryItem;
            }
        }

        return [];
    }

    private function formatDigitalStock(DigitalStock $stock): array
    {
        return [
            'id' => $stock->id,
            'account_type' => $stock->account_type,
            'email' => $stock->email,
            'username' => $stock->username,
            'password' => $stock->password,
            'license_code' => $stock->license_code,
            'notes' => $stock->notes,
        ];
    }

    private function normalizeStockArray(array $stock): array
    {
        return [
            'id' => $stock['id'] ?? null,
            'account_type' => $stock['account_type'] ?? null,
            'email' => $stock['email'] ?? null,
            'username' => $stock['username'] ?? null,
            'password' => $stock['password'] ?? null,
            'license_code' => $stock['license_code'] ?? null,
            'notes' => $stock['notes'] ?? null,
        ];
    }
}