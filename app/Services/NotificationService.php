<?php

namespace App\Services;

use App\Models\Notification;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Delivery;
use App\Models\User;
use Illuminate\Support\Facades\Mail;

class NotificationService
{
    /**
     * Send order confirmation to customer.
     * 
     * @param Order $order
     * @return void
     */
    public function sendOrderConfirmation(Order $order): void
    {
        $order->load('user', 'items.variant.product');

        // Send email notification
        Mail::send('emails.order-confirmation', ['order' => $order], function ($message) use ($order) {
            $message->to($order->user->email, $order->user->name)
                ->subject('Order Confirmation - ' . $order->order_number);
        });

        // Create in-app notification
        $this->createInAppNotification(
            $order->user,
            'order_created',
            [
                'title' => 'Order Created',
                'message' => "Your order {$order->order_number} has been created successfully.",
                'order_id' => $order->id,
                'order_number' => $order->order_number,
                'total_amount' => $order->total_amount,
            ]
        );

        // Send admin alert
        $this->sendAdminAlert('new_order', [
            'order_id' => $order->id,
            'order_number' => $order->order_number,
            'customer_name' => $order->user->name,
            'total_amount' => $order->total_amount,
        ]);
    }

    /**
     * Send payment confirmation to customer.
     * 
     * @param Payment $payment
     * @return void
     */
    public function sendPaymentConfirmation(Payment $payment): void
    {
        $payment->load('order.user', 'order.items.variant.product');

        // Send email notification
        Mail::send('emails.payment-confirmation', ['payment' => $payment], function ($message) use ($payment) {
            $message->to($payment->order->user->email, $payment->order->user->name)
                ->subject('Payment Confirmed - ' . $payment->order->order_number);
        });

        // Create in-app notification
        $this->createInAppNotification(
            $payment->order->user,
            'payment_success',
            [
                'title' => 'Payment Confirmed',
                'message' => "Payment for order {$payment->order->order_number} has been confirmed.",
                'payment_id' => $payment->id,
                'order_id' => $payment->order->id,
                'order_number' => $payment->order->order_number,
                'amount' => $payment->amount,
            ]
        );

        // Send admin alert
        $this->sendAdminAlert('payment_success', [
            'payment_id' => $payment->id,
            'order_id' => $payment->order->id,
            'order_number' => $payment->order->order_number,
            'customer_name' => $payment->order->user->name,
            'amount' => $payment->amount,
        ]);
    }

    /**
     * Send delivery notification with digital product content to customer.
     * 
     * @param Delivery $delivery
     * @return void
     */
    public function sendDeliveryNotification(Delivery $delivery): void
    {
        $delivery->load('order.user', 'order.items.variant.product');

        // Send email notification with digital content
        Mail::send('emails.delivery-notification', ['delivery' => $delivery], function ($message) use ($delivery) {
            $message->to($delivery->order->user->email, $delivery->order->user->name)
                ->subject('Your Digital Products - ' . $delivery->order->order_number);
        });

        // Create in-app notification
        $this->createInAppNotification(
            $delivery->order->user,
            'delivery_complete',
            [
                'title' => 'Products Delivered',
                'message' => "Your digital products for order {$delivery->order->order_number} have been delivered.",
                'delivery_id' => $delivery->id,
                'order_id' => $delivery->order->id,
                'order_number' => $delivery->order->order_number,
                'delivery_content' => $delivery->delivery_content,
            ]
        );
    }

    /**
     * Send alert notification to all admin users.
     * 
     * @param string $type
     * @param array $data
     * @return void
     */
    public function sendAdminAlert(string $type, array $data): void
    {
        // Get all admin users
        $admins = User::where('role', 'admin')->where('status', true)->get();

        foreach ($admins as $admin) {
            // Send email notification
            Mail::send('emails.admin-alert', ['type' => $type, 'data' => $data], function ($message) use ($admin, $type) {
                $message->to($admin->email, $admin->name)
                    ->subject('Admin Alert - ' . ucwords(str_replace('_', ' ', $type)));
            });

            // Create in-app notification
            $this->createInAppNotification(
                $admin,
                'admin_alert',
                array_merge(['title' => $this->getAdminAlertTitle($type)], $data)
            );
        }
    }

    /**
     * Create an in-app notification for a user.
     * 
     * @param User $user
     * @param string $type
     * @param array $data
     * @return Notification
     */
    public function createInAppNotification(User $user, string $type, array $data): Notification
    {
        return Notification::create([
            'user_id' => $user->id,
            'type' => $type,
            'title' => $data['title'] ?? 'Notification',
            'message' => $data['message'] ?? '',
            'data' => $data,
        ]);
    }

    /**
     * Get admin alert title based on type.
     * 
     * @param string $type
     * @return string
     */
    private function getAdminAlertTitle(string $type): string
    {
        return match ($type) {
            'new_order' => 'New Order Received',
            'payment_success' => 'Payment Received',
            default => ucwords(str_replace('_', ' ', $type)),
        };
    }
}
