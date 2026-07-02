<?php

namespace App\Services;

use App\Models\DigitalStock;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\ProductVariant;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class OrderService
{
    /**
     * Create a new order for a customer.
     *
     * @param User $user
     * @param array $items Array of items: [['variant_id' => int, 'quantity' => int], ...]
     * @return Order
     * @throws \Exception
     */
    public function createOrder(User $user, array $items): Order
    {
        $items = $this->normalizeItems($items);

        if (empty($items)) {
            throw new \Exception('Pesanan harus memiliki minimal 1 item.');
        }

        return DB::transaction(function () use ($user, $items) {
            $this->validateStockAvailabilityOrFail($items, true);

            $order = Order::create([
                'user_id' => $user->id,
                'order_number' => $this->generateOrderNumber(),
                'status' => 'pending',
                'total_amount' => 0,
            ]);

            $totalAmount = 0;

            foreach ($items as $item) {
                $variant = ProductVariant::with('product')->findOrFail($item['variant_id']);
                $quantity = (int) $item['quantity'];
                $price = $variant->price;
                $subtotal = $price * $quantity;

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_variant_id' => $variant->id,
                    'product_name' => $variant->product->name,
                    'variant_name' => $variant->variant_name,
                    'quantity' => $quantity,
                    'price' => $price,
                    'subtotal' => $subtotal,
                ]);

                $totalAmount += $subtotal;
            }

            $order->update([
                'total_amount' => $totalAmount,
            ]);

            $order->load('items');
            $this->reserveStock($order);

            Payment::create([
                'order_id' => $order->id,
                'payment_method' => 'qris_dummy',
                'amount' => $totalAmount,
                'status' => 'pending',
            ]);

            return $order->refresh()->load(['items.variant.product', 'payment']);
        });
    }

    /**
     * Normalize item rows so duplicate variants are merged before stock is checked.
     * This prevents a duplicate variant row from passing validation by accident.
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
     * Validate that sufficient stock is available for all items.
     */
    public function validateStockAvailability(array $items): bool
    {
        try {
            $this->validateStockAvailabilityOrFail($this->normalizeItems($items));
            return true;
        } catch (\Exception $e) {
            return false;
        }
    }

    /**
     * Validate stock availability with a clear error message.
     *
     * @throws \Exception
     */
    private function validateStockAvailabilityOrFail(array $items, bool $lockRows = false): void
    {
        foreach ($items as $item) {
            $variant = ProductVariant::with('product')->findOrFail($item['variant_id']);
            $requestedQuantity = (int) $item['quantity'];

            $query = DigitalStock::available()->forVariant($variant->id);

            if ($lockRows) {
                $query->lockForUpdate();
            }

            $availableCount = $query->count();

            if ($requestedQuantity > $availableCount) {
                throw new \Exception(
                    "Stok tidak cukup untuk {$variant->product->name} - {$variant->variant_name}. " .
                    "Diminta {$requestedQuantity}, tersedia {$availableCount}."
                );
            }
        }
    }

    /**
     * Reserve stock for an order.
     *
     * @throws \Exception
     */
    public function reserveStock(Order $order): void
    {
        foreach ($order->items as $orderItem) {
            $digitalStocks = DigitalStock::available()
                ->forVariant($orderItem->product_variant_id)
                ->lockForUpdate()
                ->limit($orderItem->quantity)
                ->get();

            if ($digitalStocks->count() !== (int) $orderItem->quantity) {
                throw new \Exception(
                    "Stok tidak cukup untuk {$orderItem->product_name} - {$orderItem->variant_name}. " .
                    "Diminta {$orderItem->quantity}, tersedia {$digitalStocks->count()}."
                );
            }

            foreach ($digitalStocks as $stock) {
                $stock->update([
                    'status' => 'reserved',
                    'order_item_id' => $orderItem->id,
                ]);
            }
        }
    }

    /**
     * Release reserved stock back to available, for example when order is cancelled.
     */
    public function releaseStock(Order $order): void
    {
        foreach ($order->items as $orderItem) {
            DigitalStock::where('order_item_id', $orderItem->id)
                ->where('status', 'reserved')
                ->get()
                ->each(fn (DigitalStock $stock) => $stock->release());
        }
    }

    /**
     * Get orders for a specific customer with optional status filter and search.
     */
    public function getCustomerOrders(User $user, ?string $status = null, ?string $search = null): Collection
    {
        $query = Order::forCustomer($user->id)
            ->with(['items.variant.product', 'payment', 'delivery'])
            ->orderBy('created_at', 'desc');

        if ($status !== null) {
            $query->byStatus($status);
        }

        if ($search !== null && $search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('order_number', 'like', '%' . $search . '%')
                    ->orWhereHas('items.variant.product', function ($productQuery) use ($search) {
                        $productQuery->where('name', 'like', '%' . $search . '%');
                    })
                    ->orWhereHas('items', function ($itemQuery) use ($search) {
                        $itemQuery->where('product_name', 'like', '%' . $search . '%')
                            ->orWhere('variant_name', 'like', '%' . $search . '%');
                    });
            });
        }

        return $query->get();
    }

    /**
     * Get order details by order number.
     */
    public function getOrderDetails(string $orderNumber): Order
    {
        return Order::where('order_number', $orderNumber)
            ->with([
                'user',
                'items.variant.product',
                'items.digitalStocks',
                'payment',
                'delivery',
            ])
            ->firstOrFail();
    }

    /**
     * Cancel an order and release reserved stock.
     */
    public function cancelOrder(Order $order): bool
    {
        if (!in_array($order->status, ['pending', 'paid'], true)) {
            return false;
        }

        DB::transaction(function () use ($order) {
            $this->releaseStock($order);
            $order->cancel();
        });

        return true;
    }

    /**
     * Generate a unique order number in format ORD-YYYYMMDD-XXXXX.
     */
    private function generateOrderNumber(): string
    {
        $date = now()->format('Ymd');

        do {
            $random = str_pad((string) mt_rand(1, 99999), 5, '0', STR_PAD_LEFT);
            $orderNumber = "ORD-{$date}-{$random}";
        } while (Order::where('order_number', $orderNumber)->exists());

        return $orderNumber;
    }
}
