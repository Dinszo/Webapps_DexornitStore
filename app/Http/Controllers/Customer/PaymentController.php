<?php

namespace App\Http\Controllers\Customer;

use App\Events\PaymentSuccessful;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Payment;
use App\Services\OrderService;
use App\Services\PaymentService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PaymentController extends Controller
{
    public function __construct(
        protected PaymentService $paymentService,
        protected OrderService $orderService
    ) {}

    /**
     * Menampilkan halaman pembayaran QRIS dummy.
     */
    public function show(Order $order)
    {
        abort_unless($order->user_id === auth()->id(), 403, 'Unauthorized access to this order.');

        $order->loadMissing([
            'user',
            'items.variant.product',
            'payment',
            'delivery',
        ]);

        if ($order->status === 'completed') {
            return redirect()
                ->route('customer.orders.show', $order->order_number)
                ->with('info', 'Pesanan ini sudah selesai dan produk digital sudah dikirim.');
        }

        if ($order->status === 'cancelled') {
            return redirect()
                ->route('customer.orders.show', $order->order_number)
                ->with('error', 'Pesanan ini sudah dibatalkan.');
        }

        if ($order->status !== 'pending') {
            return redirect()
                ->route('customer.orders.show', $order->order_number)
                ->with('error', 'Pesanan ini tidak berada pada status menunggu pembayaran.');
        }

        $payment = $order->payment;

        if (!$payment) {
            try {
                $payment = Payment::create([
                    'order_id' => $order->id,
                    'amount' => $order->total_amount,
                    'payment_method' => 'qris_dummy',
                    'status' => 'pending',
                ]);

                $order->setRelation('payment', $payment);
            } catch (\Exception $e) {
                return redirect()
                    ->route('customer.orders.show', $order->order_number)
                    ->with('error', 'Gagal membuat data pembayaran: ' . $e->getMessage());
            }
        }

        if ($payment->isSuccess()) {
            return redirect()
                ->route('customer.orders.show', $order->order_number)
                ->with('info', 'Pembayaran sudah berhasil diproses.');
        }

        return view('customer.payment.show', compact('order', 'payment'));
    }

    /**
     * Memproses tombol "Sudah Bayar".
     */
    public function confirm(Order $order)
    {
        abort_unless($order->user_id === auth()->id(), 403, 'Unauthorized access to this order.');

        $shouldProcessDelivery = false;
        $paymentId = null;

        try {
            DB::transaction(function () use ($order, &$shouldProcessDelivery, &$paymentId) {
                $lockedOrder = Order::where('id', $order->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                $lockedOrder->load([
                    'payment',
                    'delivery',
                ]);

                if ($lockedOrder->status === 'completed') {
                    $shouldProcessDelivery = false;
                    return;
                }

                if ($lockedOrder->status === 'cancelled') {
                    throw new \Exception('Pesanan sudah dibatalkan dan tidak bisa dibayar.');
                }

                if ($lockedOrder->status !== 'pending') {
                    throw new \Exception('Pesanan tidak bisa dibayar. Status saat ini: ' . $lockedOrder->status);
                }

                $payment = $lockedOrder->payment;

                if (!$payment) {
                    $payment = Payment::create([
                        'order_id' => $lockedOrder->id,
                        'amount' => $lockedOrder->total_amount,
                        'payment_method' => 'qris_dummy',
                        'status' => 'pending',
                    ]);
                }

                if ($payment->status === 'failed') {
                    throw new \Exception('Pembayaran sudah dibatalkan dan tidak bisa dikonfirmasi ulang.');
                }

                if (!$payment->isSuccess()) {
                    $payment->markAsSuccess();
                }

                if ($lockedOrder->status === 'pending') {
                    $lockedOrder->markAsPaid();
                }

                $lockedOrder->refresh();

                $shouldProcessDelivery = $lockedOrder->status === 'paid'
                    && !$lockedOrder->delivery()->exists();

                $paymentId = $payment->id;
            });

            if ($shouldProcessDelivery && $paymentId) {
                $payment = Payment::with('order')->findOrFail($paymentId);
                event(new PaymentSuccessful($payment));
            }

            $order->refresh();
            $order->loadMissing(['delivery']);

            if ($order->status === 'completed') {
                return redirect()
                    ->route('customer.orders.show', $order->order_number)
                    ->with('success', 'Pembayaran berhasil. Produk digital sudah dikirim dan bisa dilihat di detail pesanan.');
            }

            if ($order->status === 'paid') {
                return redirect()
                    ->route('customer.orders.show', $order->order_number)
                    ->with('info', 'Pembayaran berhasil. Produk digital sedang diproses.');
            }

            return redirect()
                ->route('customer.orders.show', $order->order_number)
                ->with('info', 'Pesanan sudah diproses sebelumnya.');
        } catch (\Exception $e) {
            Log::error('Payment confirmation failed', [
                'order_id' => $order->id,
                'order_number' => $order->order_number,
                'error' => $e->getMessage(),
            ]);

            return redirect()
                ->route('customer.payment.show', $order)
                ->with('error', 'Terjadi kesalahan saat memproses pembayaran: ' . $e->getMessage());
        }
    }

    /**
     * Membatalkan pesanan saat masih menunggu pembayaran.
     */
    public function cancel(Order $order)
    {
        abort_unless($order->user_id === auth()->id(), 403, 'Unauthorized access to this order.');

        try {
            DB::transaction(function () use ($order) {
                $lockedOrder = Order::where('id', $order->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                $lockedOrder->load([
                    'items.digitalStocks',
                    'payment',
                ]);

                if ($lockedOrder->status === 'completed') {
                    throw new \Exception('Pesanan yang sudah selesai tidak bisa dibatalkan.');
                }

                if ($lockedOrder->status === 'paid') {
                    throw new \Exception('Pesanan yang sudah dibayar tidak bisa dibatalkan dari halaman customer.');
                }

                if ($lockedOrder->status === 'cancelled') {
                    return;
                }

                if ($lockedOrder->status !== 'pending') {
                    throw new \Exception('Pesanan tidak bisa dibatalkan. Status saat ini: ' . $lockedOrder->status);
                }

                $this->orderService->releaseStock($lockedOrder);

                if ($lockedOrder->payment && $lockedOrder->payment->status !== 'success') {
                    $lockedOrder->payment->update([
                        'status' => 'failed',
                    ]);
                }

                $lockedOrder->cancel();
            });

            return redirect()
                ->route('customer.orders.index')
                ->with('success', 'Pesanan berhasil dibatalkan dan stok yang di-reserve sudah dikembalikan.');
        } catch (\Exception $e) {
            Log::error('Customer payment cancellation failed', [
                'order_id' => $order->id,
                'order_number' => $order->order_number,
                'error' => $e->getMessage(),
            ]);

            return redirect()
                ->route('customer.payment.show', $order)
                ->with('error', 'Gagal membatalkan pesanan: ' . $e->getMessage());
        }
    }
}