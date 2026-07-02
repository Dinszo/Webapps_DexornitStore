<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use App\Models\Product;
use App\Models\DigitalStock;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardService
{
    /**
     * Get total revenue from completed orders.
     * 
     * @return float
     */
    public function getTotalRevenue(): float
    {
        return (float) Order::where('status', 'completed')
            ->sum('total_amount');
    }

    /**
     * Get order counts grouped by status.
     * 
     * @return array ['pending' => int, 'paid' => int, 'completed' => int, 'cancelled' => int]
     */
    public function getOrderCountsByStatus(): array
    {
        $counts = Order::select('status', DB::raw('count(*) as count'))
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();

        // Ensure all statuses are present, even if count is 0
        return [
            'pending' => $counts['pending'] ?? 0,
            'paid' => $counts['paid'] ?? 0,
            'completed' => $counts['completed'] ?? 0,
            'cancelled' => $counts['cancelled'] ?? 0,
        ];
    }

    /**
     * Get total number of registered customers.
     * 
     * @return int
     */
    public function getTotalCustomers(): int
    {
        return User::where('role', 'customer')->count();
    }

    /**
     * Get total number of active digital products.
     * 
     * @return int
     */
    public function getTotalActiveProducts(): int
    {
        return Product::where('status', true)->count();
    }

    /**
     * Get total available digital stock count.
     * 
     * @return int
     */
    public function getAvailableStockCount(): int
    {
        return DigitalStock::where('status', 'available')->count();
    }

    /**
     * Get daily sales aggregation for the last N days.
     * 
     * @param int $days Number of days to look back (default: 30)
     * @return array [['date' => 'YYYY-MM-DD', 'total' => float], ...]
     */
    public function getDailySales(int $days = 30): array
    {
        $startDate = Carbon::now()->subDays($days - 1)->startOfDay();
        
        $sales = Order::select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('SUM(total_amount) as total')
            )
            ->where('created_at', '>=', $startDate)
            ->whereIn('status', ['completed', 'paid'])
            ->groupBy(DB::raw('DATE(created_at)'))
            ->orderBy('date', 'asc')
            ->get()
            ->map(function ($item) {
                return [
                    'date' => $item->date,
                    'total' => (float) $item->total,
                ];
            })
            ->toArray();

        // Fill in missing dates with 0 sales
        $result = [];
        for ($i = 0; $i < $days; $i++) {
            $date = Carbon::now()->subDays($days - 1 - $i)->format('Y-m-d');
            $found = array_filter($sales, function ($item) use ($date) {
                return $item['date'] === $date;
            });

            if (!empty($found)) {
                $result[] = array_values($found)[0];
            } else {
                $result[] = [
                    'date' => $date,
                    'total' => 0.0,
                ];
            }
        }

        return $result;
    }

    /**
     * Get best-selling products ranking.
     * 
     * @param int $limit Number of products to return (default: 10)
     * @return array [['product_id' => int, 'product_name' => string, 'total_quantity' => int, 'total_revenue' => float], ...]
     */
    public function getBestSellingProducts(int $limit = 10): array
    {
        return OrderItem::select(
                'products.id as product_id',
                'products.name as product_name',
                DB::raw('SUM(order_items.quantity) as total_quantity'),
                DB::raw('SUM(order_items.subtotal) as total_revenue')
            )
            ->join('product_variants', 'order_items.product_variant_id', '=', 'product_variants.id')
            ->join('products', 'product_variants.product_id', '=', 'products.id')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->whereIn('orders.status', ['completed', 'paid'])
            ->groupBy('products.id', 'products.name')
            ->orderBy('total_quantity', 'desc')
            ->limit($limit)
            ->get()
            ->map(function ($item) {
                return [
                    'product_id' => $item->product_id,
                    'product_name' => $item->product_name,
                    'total_quantity' => (int) $item->total_quantity,
                    'total_revenue' => (float) $item->total_revenue,
                ];
            })
            ->toArray();
    }

    /**
     * Get recent orders ordered by created_at descending.
     * 
     * @param int $limit Number of orders to return (default: 10)
     * @return Collection
     */
    public function getRecentOrders(int $limit = 10): Collection
    {
        return Order::with(['user', 'items'])
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();
    }

    /**
     * Get total stock count across all product variants.
     * 
     * @return int
     */
    public function getTotalStockCount(): int
    {
        return DigitalStock::count();
    }

    /**
     * Get product variants with low stock (< threshold).
     * 
     * @param int $threshold Stock threshold (default: 5)
     * @return Collection
     */
    public function getLowStockVariants(int $threshold = 5): Collection
    {
        $variants = DB::table('product_variants')
            ->select(
                'product_variants.id',
                'product_variants.variant_name',
                'product_variants.price',
                'products.id as product_id',
                'products.name as product_name',
                DB::raw('COUNT(CASE WHEN digital_stocks.status = "available" THEN 1 END) as available_stock')
            )
            ->join('products', 'product_variants.product_id', '=', 'products.id')
            ->leftJoin('digital_stocks', 'product_variants.id', '=', 'digital_stocks.product_variant_id')
            ->groupBy('product_variants.id', 'product_variants.variant_name', 'product_variants.price', 'products.id', 'products.name')
            ->havingRaw('available_stock < ?', [$threshold])
            ->orderBy('available_stock', 'asc')
            ->get();

        return $variants;
    }

    /**
     * Get stock statistics summary.
     * 
     * @return array
     */
    public function getStockStatistics(): array
    {
        $stats = DigitalStock::select(
                DB::raw('COUNT(*) as total'),
                DB::raw('COUNT(CASE WHEN status = "available" THEN 1 END) as available'),
                DB::raw('COUNT(CASE WHEN status = "reserved" THEN 1 END) as reserved'),
                DB::raw('COUNT(CASE WHEN status = "sold" THEN 1 END) as sold')
            )
            ->first();

        return [
            'total' => (int) $stats->total,
            'available' => (int) $stats->available,
            'reserved' => (int) $stats->reserved,
            'sold' => (int) $stats->sold,
        ];
    }
}
