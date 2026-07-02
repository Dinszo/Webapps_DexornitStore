<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Payment;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class PaymentService
{
    /**
     * Create a new payment for an order.
     * 
     * @param Order $order
     * @return Payment
     * @throws \Exception
     */
    public function createPayment(Order $order): Payment
    {
        // Verify no duplicate payment exists
        if (!$this->verifyPaymentNotDuplicate($order)) {
            throw new \Exception('Payment already exists for this order.');
        }

        $payment = new Payment();
        $payment->order_id = $order->id;
        $payment->amount = $order->total_amount;
        $payment->payment_method = 'qris_dummy';
        $payment->status = 'pending';
        $payment->save();

        return $payment;
    }

    /**
     * Process payment and update order status.
     * 
     * @param Payment $payment
     * @return bool
     * @throws \Exception
     */
    public function processPayment(Payment $payment): bool
    {
        // Prevent duplicate payment processing
        if ($payment->isSuccess()) {
            throw new \Exception('Payment has already been processed successfully.');
        }

        return DB::transaction(function () use ($payment) {
            // Mark payment as successful
            $payment->markAsSuccess();

            // Update order status to paid
            $order = $payment->order;
            $order->markAsPaid();

            return true;
        });
    }

    /**
     * Verify that no duplicate payment exists for an order.
     * 
     * @param Order $order
     * @return bool Returns true if no payment exists, false if payment already exists
     */
    public function verifyPaymentNotDuplicate(Order $order): bool
    {
        return !Payment::where('order_id', $order->id)->exists();
    }

    /**
     * Get payments within a date range.
     * 
     * @param Carbon $start
     * @param Carbon $end
     * @return Collection
     */
    public function getPaymentsByDateRange(Carbon $start, Carbon $end): Collection
    {
        return Payment::with(['order.user'])
            ->whereBetween('created_at', [$start, $end])
            ->orderBy('created_at', 'desc')
            ->get();
    }
}
