<?php

namespace App\Listeners;

use App\Events\PaymentSuccessful;
use App\Services\DeliveryService;
use Illuminate\Support\Facades\Log;

class ProcessAutoDelivery
{
    public function __construct(
        private DeliveryService $deliveryService
    ) {}

    /**
     * Menjalankan auto-delivery setelah pembayaran berhasil.
     */
    public function handle(PaymentSuccessful $event): void
    {
        $payment = $event->payment;
        $payment->loadMissing(['order.delivery']);

        $order = $payment->order;

        if (!$order) {
            Log::warning('Auto-delivery skipped because payment has no order.', [
                'payment_id' => $payment->id,
            ]);

            return;
        }

        $order->refresh();
        $order->loadMissing(['delivery']);

        Log::info('ProcessAutoDelivery triggered', [
            'payment_id' => $payment->id,
            'order_id' => $order->id,
            'order_number' => $order->order_number,
            'order_status' => $order->status,
            'payment_status' => $payment->status,
        ]);

        /*
         * Kalau order sudah completed dan delivery sudah ada,
         * berarti proses sebelumnya sudah berhasil.
         * Jangan diproses ulang.
         */
        if ($order->status === 'completed' && $order->delivery) {
            Log::info('Auto-delivery skipped because order is already completed.', [
                'order_id' => $order->id,
                'order_number' => $order->order_number,
            ]);

            return;
        }

        /*
         * Delivery hanya diproses untuk order paid.
         */
        if ($order->status !== 'paid') {
            Log::warning('Auto-delivery skipped because order status is not paid.', [
                'order_id' => $order->id,
                'order_number' => $order->order_number,
                'order_status' => $order->status,
            ]);

            return;
        }

        try {
            $this->deliveryService->deliver($order);

            Log::info('Auto-delivery completed successfully.', [
                'order_id' => $order->id,
                'order_number' => $order->order_number,
            ]);
        } catch (\Exception $e) {
            Log::error('Auto-delivery failed.', [
                'order_id' => $order->id,
                'order_number' => $order->order_number,
                'error' => $e->getMessage(),
            ]);

            throw $e;
        }
    }
} 