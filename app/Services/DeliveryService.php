<?php

namespace App\Services;

use App\Models\Delivery;
use App\Models\DigitalStock;
use App\Models\Order;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class DeliveryService
{
    private NotificationService $notificationService;

    public function __construct(NotificationService $notificationService)
    {
        $this->notificationService = $notificationService;
    }

    /**
     * Mengirim produk digital untuk order.
     *
     * Dibuat aman terhadap proses ganda:
     * - Kalau order sudah completed dan delivery sudah ada, kembalikan delivery lama.
     * - Kalau order paid dan belum ada delivery, proses normal.
     */
    public function deliver(Order $order): Delivery
    {
        $order->refresh();
        $order->loadMissing(['items', 'delivery']);

        /*
         * Jika order sudah completed dan delivery sudah ada,
         * jangan error. Anggap delivery sudah berhasil.
         */
        if ($order->status === 'completed' && $order->delivery) {
            return $order->delivery;
        }

        /*
         * Jika delivery sudah ada tapi status order belum completed,
         * rapikan status order menjadi completed.
         */
        if ($order->delivery) {
            if ($order->status !== 'completed') {
                $order->markAsCompleted();
            }

            return $order->delivery;
        }

        if ($order->status !== 'paid') {
            throw new \Exception(
                "Cannot deliver order {$order->order_number}. Order status must be 'paid', current status: {$order->status}"
            );
        }

        return DB::transaction(function () use ($order) {
            $lockedOrder = Order::where('id', $order->id)
                ->lockForUpdate()
                ->firstOrFail();

            $lockedOrder->load(['items', 'delivery']);

            /*
             * Cek ulang di dalam transaction.
             * Ini penting kalau ada request ganda yang masuk hampir bersamaan.
             */
            if ($lockedOrder->status === 'completed' && $lockedOrder->delivery) {
                return $lockedOrder->delivery;
            }

            if ($lockedOrder->delivery) {
                if ($lockedOrder->status !== 'completed') {
                    $lockedOrder->markAsCompleted();
                }

                return $lockedOrder->delivery;
            }

            if ($lockedOrder->status !== 'paid') {
                throw new \Exception(
                    "Cannot deliver order {$lockedOrder->order_number}. Order status must be 'paid', current status: {$lockedOrder->status}"
                );
            }

            $deliveryContent = $this->assignDigitalStocksToOrder($lockedOrder);

            $lockedOrder->markAsCompleted();

            $delivery = Delivery::create([
                'order_id' => $lockedOrder->id,
                'delivered_at' => now(),
                'delivery_content' => $deliveryContent,
            ]);

            $this->notificationService->sendDeliveryNotification($delivery);

            Log::info('Order delivered successfully', [
                'order_id' => $lockedOrder->id,
                'order_number' => $lockedOrder->order_number,
                'delivery_id' => $delivery->id,
                'customer_id' => $lockedOrder->user_id,
            ]);

            return $delivery;
        });
    }

    /**
     * Mengambil stok reserved milik order item,
     * mengubah statusnya menjadi sold,
     * lalu menyusun data delivery untuk customer.
     */
    public function assignDigitalStocksToOrder(Order $order): array
    {
        $deliveryContent = [];

        foreach ($order->items as $orderItem) {
            $digitalStocks = DigitalStock::where('order_item_id', $orderItem->id)
                ->where('status', 'reserved')
                ->lockForUpdate()
                ->get();

            if ($digitalStocks->isEmpty()) {
                throw new \Exception("Tidak ada stok digital reserved untuk item pesanan {$orderItem->id}.");
            }

            if ($digitalStocks->count() !== (int) $orderItem->quantity) {
                throw new \Exception(
                    "Jumlah stok tidak cocok untuk item pesanan {$orderItem->id}. " .
                    "Dibutuhkan {$orderItem->quantity}, ditemukan {$digitalStocks->count()}."
                );
            }

            $stockItems = [];

            foreach ($digitalStocks as $stock) {
                $stock->markAsSold();

                $stockData = [
                    'id' => $stock->id,
                    'account_type' => $stock->account_type,
                    'email' => $stock->email,
                    'username' => $stock->username,
                    'password' => $stock->password,
                    'license_code' => $stock->license_code,
                    'notes' => $stock->notes,
                ];

                $stockItems[] = $stockData;
            }

            $deliveryContent[] = [
                'order_item_id' => $orderItem->id,
                'product_name' => $orderItem->product_name,
                'variant_name' => $orderItem->variant_name,
                'quantity' => $orderItem->quantity,
                'digital_stocks' => $stockItems,
            ];
        }

        return $deliveryContent;
    }

    /**
     * Mengirim ulang notifikasi delivery.
     */
    public function resendDelivery(Order $order): bool
    {
        $order->refresh();
        $order->loadMissing(['delivery']);

        if ($order->status !== 'completed') {
            throw new \Exception("Tidak bisa mengirim ulang delivery untuk order {$order->order_number}. Order harus completed.");
        }

        if (!$order->delivery) {
            throw new \Exception("Data delivery untuk order {$order->order_number} tidak ditemukan.");
        }

        $this->notificationService->sendDeliveryNotification($order->delivery);

        Log::info('Delivery resent successfully', [
            'order_id' => $order->id,
            'order_number' => $order->order_number,
            'delivery_id' => $order->delivery->id,
            'customer_id' => $order->user_id,
        ]);

        return true;
    }
}