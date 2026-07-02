<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CustomerDashboardController extends Controller
{
    /**
     * Display the customer dashboard.
     */
    public function index()
    {
        $user = Auth::user();
        
        // Get order statistics for the customer
        $totalOrders = Order::where('user_id', $user->id)->count();
        $totalSpent = Order::where('user_id', $user->id)
            ->whereIn('status', ['paid', 'completed'])
            ->sum('total_amount');
        
        // Get order counts by status
        $orderCounts = [
            'pending' => Order::where('user_id', $user->id)->where('status', 'pending')->count(),
            'paid' => Order::where('user_id', $user->id)->where('status', 'paid')->count(),
            'completed' => Order::where('user_id', $user->id)->where('status', 'completed')->count(),
            'cancelled' => Order::where('user_id', $user->id)->where('status', 'cancelled')->count(),
        ];
        
        // Load recent orders for the authenticated customer (limit 10)
        $recentOrders = Order::where('user_id', $user->id)
            ->with(['items.productVariant.product', 'payment'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();
        
        // Load unread notifications count
        $unreadNotificationsCount = 0;
        if (class_exists(Notification::class)) {
            $unreadNotificationsCount = Notification::where('user_id', $user->id)
                ->whereNull('read_at')
                ->count();
        }
        
        // Get monthly spending data for chart (last 6 months)
        $monthlySpending = Order::where('user_id', $user->id)
            ->whereIn('status', ['paid', 'completed'])
            ->select(
                DB::raw('DATE_FORMAT(created_at, "%Y-%m") as month'),
                DB::raw('SUM(total_amount) as total')
            )
            ->groupBy('month')
            ->orderBy('month', 'desc')
            ->limit(6)
            ->get()
            ->reverse()
            ->values();
        
        return view('customer.dashboard.index', compact(
            'totalOrders',
            'totalSpent',
            'orderCounts',
            'recentOrders',
            'unreadNotificationsCount',
            'monthlySpending'
        ));
    }
}
