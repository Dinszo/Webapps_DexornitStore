<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\DashboardService;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * DashboardController constructor.
     */
    public function __construct(
        private DashboardService $dashboardService
    ) {}

    /**
     * Display the admin dashboard.
     */
    public function index()
    {
        // Get statistics from DashboardService
        $totalRevenue = $this->dashboardService->getTotalRevenue();
        $orderCounts = $this->dashboardService->getOrderCountsByStatus();
        $totalCustomers = $this->dashboardService->getTotalCustomers();
        $totalProducts = $this->dashboardService->getTotalActiveProducts();
        $availableStock = $this->dashboardService->getAvailableStockCount();
        
        // Get chart data
        $dailySales = $this->dashboardService->getDailySales(30);
        $bestSellingProducts = $this->dashboardService->getBestSellingProducts(10);
        
        // Get recent orders
        $recentOrders = $this->dashboardService->getRecentOrders(10);

        // Get stock statistics and low stock alerts
        $stockStats = $this->dashboardService->getStockStatistics();
        $lowStockVariants = $this->dashboardService->getLowStockVariants(5);

        return view('admin.dashboard', compact(
            'totalRevenue',
            'orderCounts',
            'totalCustomers',
            'totalProducts',
            'availableStock',
            'dailySales',
            'bestSellingProducts',
            'recentOrders',
            'stockStats',
            'lowStockVariants'
        ));
    }
}
