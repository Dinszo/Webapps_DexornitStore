<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class AdminCustomerController extends Controller
{
    /**
     * Display a listing of all customers.
     */
    public function index(Request $request)
    {
        $query = User::query()->customers()->with(['orders']);

        // Search by name or email
        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $customers = $query->orderBy('created_at', 'desc')->paginate(15);

        // Calculate total orders for each customer
        foreach ($customers as $customer) {
            $customer->total_orders = $customer->orders()->count();
        }

        return view('admin.customers.index', compact('customers'));
    }

    /**
     * Display the specified customer details.
     */
    public function show(User $customer)
    {
        // Ensure the user is a customer
        if (!$customer->isCustomer()) {
            abort(404);
        }

        // Load orders with totals
        $orders = $customer->orders()
            ->orderBy('created_at', 'desc')
            ->get();

        // Calculate total spending (completed orders only)
        $totalSpending = $customer->orders()
            ->where('status', 'completed')
            ->sum('total_amount');

        return view('admin.customers.show', compact('customer', 'orders', 'totalSpending'));
    }

    /**
     * Toggle customer account status (active/disabled).
     */
    public function toggleStatus(User $customer)
    {
        // Ensure the user is a customer
        if (!$customer->isCustomer()) {
            return response()->json([
                'success' => false,
                'message' => 'User is not a customer.'
            ], 400);
        }

        // Toggle status
        $customer->status = !$customer->status;
        $customer->save();

        return response()->json([
            'success' => true,
            'status' => $customer->status,
            'message' => $customer->status 
                ? 'Customer account has been activated.' 
                : 'Customer account has been disabled.'
        ]);
    }
}
