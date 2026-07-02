<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use Illuminate\Http\Request;

class AdminPaymentController extends Controller
{
    /**
     * Display a listing of payments with filtering.
     */
    public function index(Request $request)
    {
        $query = Payment::with(['order.user']);

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by date range
        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        $payments = $query->latest()->paginate(15);

        return view('admin.payments.index', compact('payments'));
    }

    /**
     * Display the specified payment.
     */
    public function show(Payment $payment)
    {
        $payment->load(['order.user', 'order.items.variant.product', 'order.delivery']);

        return view('admin.payments.show', compact('payment'));
    }

    /**
     * Export payments to CSV.
     */
    public function export(Request $request)
    {
        $query = Payment::with(['order.user']);

        // Apply same filters as index
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        $payments = $query->latest()->get();

        // Generate CSV filename
        $filename = 'payments_export_' . now()->format('Y-m-d_His') . '.csv';

        // Set headers for CSV download
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        // Create CSV callback
        $callback = function() use ($payments) {
            $file = fopen('php://output', 'w');

            // CSV Header
            fputcsv($file, [
                'Payment ID',
                'Order Number',
                'Customer Name',
                'Customer Email',
                'Amount',
                'Payment Method',
                'Status',
                'Paid At',
                'Created At'
            ]);

            // CSV Rows
            foreach ($payments as $payment) {
                fputcsv($file, [
                    $payment->id,
                    $payment->order->order_number ?? 'N/A',
                    $payment->order->user->name ?? 'N/A',
                    $payment->order->user->email ?? 'N/A',
                    number_format($payment->amount, 2, '.', ''),
                    $payment->payment_method,
                    $payment->status,
                    $payment->paid_at ? $payment->paid_at->format('Y-m-d H:i:s') : 'N/A',
                    $payment->created_at->format('Y-m-d H:i:s')
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
