<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\DigitalStock;
use App\Services\DeliveryService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminOrderController extends Controller
{
    /**
     * The delivery service instance.
     *
     * @var DeliveryService
     */
    private DeliveryService $deliveryService;

    /**
     * Create a new controller instance.
     *
     * @param DeliveryService $deliveryService
     */
    public function __construct(DeliveryService $deliveryService)
    {
        $this->deliveryService = $deliveryService;
    }

    /**
     * Display a listing of orders with filtering and search.
     */
    public function index(Request $request)
    {
        $query = Order::with(['user', 'items.variant.product', 'payment']);

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Search by order number or customer name
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                  ->orWhereHas('user', function($subQ) use ($search) {
                      $subQ->where('name', 'like', "%{$search}%")
                           ->orWhere('email', 'like', "%{$search}%");
                  });
            });
        }

        // Order by most recent first
        $orders = $query->orderBy('created_at', 'desc')->paginate(20);

        return view('admin.orders.index', compact('orders'));
    }

    /**
     * Display the specified order details.
     */
    public function show(Order $order)
    {
        $order->load([
            'user',
            'items.variant.product',
            'items.digitalStocks',
            'payment',
            'delivery'
        ]);

        return view('admin.orders.show', compact('order'));
    }

    /**
     * Update the status of the specified order.
     */
    public function updateStatus(Request $request, Order $order)
    {
        $validated = $request->validate([
            'status' => 'required|in:completed,cancelled',
        ]);

        try {
            $newStatus = $validated['status'];

            // Handle cancellation - release reserved stock
            if ($newStatus === 'cancelled') {
                DB::transaction(function () use ($order) {
                    // Release all reserved digital stock back to available
                    foreach ($order->items as $orderItem) {
                        $reservedStocks = DigitalStock::where('order_item_id', $orderItem->id)
                            ->where('status', 'reserved')
                            ->get();

                        foreach ($reservedStocks as $stock) {
                            $stock->release();
                        }
                    }

                    // Update order status
                    $order->cancel();
                });

                return redirect()->back()
                    ->with('success', 'Order cancelled successfully. Reserved stock has been released.');
            }

            // Handle manual completion
            if ($newStatus === 'completed') {
                // Check current status
                if ($order->status === 'completed') {
                    return redirect()->back()
                        ->with('info', 'Order is already completed.');
                }

                // For pending orders, they need to be paid first
                if ($order->status === 'pending') {
                    return redirect()->back()
                        ->with('error', 'Cannot complete a pending order. Order must be paid first.');
                }

                // For paid orders, we can mark as completed
                if ($order->status === 'paid') {
                    $order->markAsCompleted();
                    
                    return redirect()->back()
                        ->with('success', 'Order marked as completed successfully.');
                }

                // For cancelled orders, prevent completion
                if ($order->status === 'cancelled') {
                    return redirect()->back()
                        ->with('error', 'Cannot complete a cancelled order.');
                }
            }

            return redirect()->back()
                ->with('error', 'Invalid status update operation.');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Failed to update order status: ' . $e->getMessage());
        }
    }

    /**
     * Resend delivery notification for the specified order.
     */
    public function resendDelivery(Order $order)
    {
        try {
            // Verify order is completed and has a delivery
            if ($order->status !== 'completed') {
                return redirect()->back()
                    ->with('error', 'Cannot resend delivery for order that is not completed.');
            }

            if (!$order->delivery) {
                return redirect()->back()
                    ->with('error', 'No delivery record found for this order.');
            }

            // Resend the delivery using DeliveryService
            $this->deliveryService->resendDelivery($order);

            return redirect()->back()
                ->with('success', 'Delivery notification resent successfully to customer.');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Failed to resend delivery: ' . $e->getMessage());
        }
    }
}
