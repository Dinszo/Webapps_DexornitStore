<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Product;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\SalesReportExport;

class ReportService
{
    /**
     * Generate sales report for a specified date range.
     * 
     * @param Carbon $startDate
     * @param Carbon $endDate
     * @return array
     */
    public function generateSalesReport(Carbon $startDate, Carbon $endDate): array
    {
        // Get all completed orders within date range
        $orders = Order::whereBetween('created_at', [$startDate, $endDate])
            ->whereIn('status', ['completed', 'paid'])
            ->with(['items.variant.product', 'payment'])
            ->get();

        // Calculate total orders, total revenue, and average order value
        $totalOrders = $orders->count();
        $totalRevenue = $orders->sum('total_amount');
        $averageOrderValue = $totalOrders > 0 ? $totalRevenue / $totalOrders : 0;

        // Generate breakdown by product
        $productBreakdown = $this->generateProductBreakdown($orders);

        // Generate breakdown by payment method
        $paymentMethodBreakdown = $this->generatePaymentMethodBreakdown($orders);

        return [
            'start_date' => $startDate->format('Y-m-d'),
            'end_date' => $endDate->format('Y-m-d'),
            'total_orders' => $totalOrders,
            'total_revenue' => round($totalRevenue, 2),
            'average_order_value' => round($averageOrderValue, 2),
            'product_breakdown' => $productBreakdown,
            'payment_method_breakdown' => $paymentMethodBreakdown,
        ];
    }

    /**
     * Generate breakdown by product.
     * 
     * @param \Illuminate\Support\Collection $orders
     * @return array
     */
    private function generateProductBreakdown($orders): array
    {
        $breakdown = [];

        foreach ($orders as $order) {
            foreach ($order->items as $item) {
                $productId = $item->variant->product->id;
                $productName = $item->variant->product->name;

                if (!isset($breakdown[$productId])) {
                    $breakdown[$productId] = [
                        'product_id' => $productId,
                        'product_name' => $productName,
                        'units_sold' => 0,
                        'revenue' => 0,
                    ];
                }

                $breakdown[$productId]['units_sold'] += $item->quantity;
                $breakdown[$productId]['revenue'] += $item->subtotal;
            }
        }

        // Sort by revenue descending
        usort($breakdown, function ($a, $b) {
            return $b['revenue'] <=> $a['revenue'];
        });

        // Round revenue values
        foreach ($breakdown as &$item) {
            $item['revenue'] = round($item['revenue'], 2);
        }

        return array_values($breakdown);
    }

    /**
     * Generate breakdown by payment method.
     * 
     * @param \Illuminate\Support\Collection $orders
     * @return array
     */
    private function generatePaymentMethodBreakdown($orders): array
    {
        $breakdown = [];

        foreach ($orders as $order) {
            if ($order->payment) {
                $method = $order->payment->payment_method;

                if (!isset($breakdown[$method])) {
                    $breakdown[$method] = [
                        'payment_method' => $method,
                        'total_orders' => 0,
                        'total_revenue' => 0,
                    ];
                }

                $breakdown[$method]['total_orders']++;
                $breakdown[$method]['total_revenue'] += $order->total_amount;
            }
        }

        // Round revenue values
        foreach ($breakdown as &$item) {
            $item['total_revenue'] = round($item['total_revenue'], 2);
        }

        return array_values($breakdown);
    }

    /**
     * Export sales report to PDF.
     * 
     * @param array $reportData
     * @return string Path to the generated PDF file
     */
    public function exportToPdf(array $reportData): string
    {
        $pdf = Pdf::loadView('admin.reports.pdf', ['data' => $reportData]);
        
        $fileName = 'sales_report_' . $reportData['start_date'] . '_to_' . $reportData['end_date'] . '.pdf';
        $filePath = storage_path('app/reports/' . $fileName);

        // Ensure the directory exists
        if (!file_exists(dirname($filePath))) {
            mkdir(dirname($filePath), 0755, true);
        }

        $pdf->save($filePath);

        return $filePath;
    }

    /**
     * Export sales report to Excel.
     * 
     * @param array $reportData
     * @return string Path to the generated Excel file
     */
    public function exportToExcel(array $reportData): string
    {
        $fileName = 'sales_report_' . $reportData['start_date'] . '_to_' . $reportData['end_date'] . '.xlsx';
        $filePath = storage_path('app/reports/' . $fileName);

        // Ensure the directory exists
        if (!file_exists(dirname($filePath))) {
            mkdir(dirname($filePath), 0755, true);
        }

        Excel::store(new SalesReportExport($reportData), 'reports/' . $fileName);

        return $filePath;
    }
}
