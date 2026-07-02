@extends('admin.layouts.admin')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')

<div class="dash-welcome">
    <div>
        <h2 class="dash-welcome__title">Welcome back, {{ Auth::user()->name }}! 👋</h2>
        <p class="dash-welcome__sub">Here's what's happening with your store today.</p>
    </div>
</div>

{{-- Statistics Cards --}}
<div class="dash-stats">
    @php
        $cards = [
            [
                'label' => 'Total Revenue',
                'value' => 'Rp ' . number_format($totalRevenue, 0, ',', '.'),
                'color' => 'var(--color-coral)',
                'icon' => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>'
            ],
            [
                'label' => 'Total Customers',
                'value' => $totalCustomers,
                'color' => 'var(--color-pastel-blue)',
                'icon' => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>'
            ],
            [
                'label' => 'Active Products',
                'value' => $totalProducts,
                'color' => 'var(--color-pastel-green)',
                'icon' => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 01-8 0"/></svg>'
            ],
            [
                'label' => 'Available Stock',
                'value' => $availableStock,
                'color' => 'var(--color-pastel-purple)',
                'icon' => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/><polyline points="3.27 6.96 12 12.01 20.73 6.96"/><line x1="12" y1="22.08" x2="12" y2="12"/></svg>'
            ],
        ];
    @endphp
    @foreach($cards as $card)
    <div class="stat-card">
        <div class="stat-card__bar" style="background: {{ $card['color'] }};"></div>
        <div class="stat-card__head">
            <div class="stat-card__icon" style="background: {{ $card['color'] }};">{!! $card['icon'] !!}</div>
        </div>
        <div class="stat-card__value">{{ $card['value'] }}</div>
        <div class="stat-card__label">{{ $card['label'] }}</div>
    </div>
    @endforeach
</div>

{{-- Order Status Cards --}}
<div class="order-stats">
    <div class="order-stat-card">
        <div class="order-stat-card__label">Pending Orders</div>
        <div class="order-stat-card__value" style="color: #FFA726;">{{ $orderCounts['pending'] }}</div>
    </div>
    <div class="order-stat-card">
        <div class="order-stat-card__label">Paid Orders</div>
        <div class="order-stat-card__value" style="color: #42A5F5;">{{ $orderCounts['paid'] }}</div>
    </div>
    <div class="order-stat-card">
        <div class="order-stat-card__label">Completed Orders</div>
        <div class="order-stat-card__value" style="color: #66BB6A;">{{ $orderCounts['completed'] }}</div>
    </div>
    <div class="order-stat-card">
        <div class="order-stat-card__label">Cancelled Orders</div>
        <div class="order-stat-card__value" style="color: #EF5350;">{{ $orderCounts['cancelled'] }}</div>
    </div>
</div>

{{-- Charts Section --}}
<div class="dash-charts">
    <div class="dash-card">
        <h3 class="dash-card__title">Daily Sales (Last 30 Days)</h3>
        <canvas id="dailySalesChart" style="max-height: 300px;"></canvas>
    </div>
    
    <div class="dash-card">
        <h3 class="dash-card__title">Best Selling Products</h3>
        <canvas id="bestSellingChart" style="max-height: 300px;"></canvas>
    </div>
</div>

{{-- Stock Management Widget --}}
<div class="dash-card" style="margin-bottom: 28px;">
    <div class="dash-card__header">
        <h3 class="dash-card__title" style="margin-bottom:0;">📦 Digital Stock Overview</h3>
    </div>

    {{-- Stock Statistics --}}
    <div class="stock-overview">
        <div class="stock-stat">
            <div class="stock-stat__value">{{ number_format($stockStats['total']) }}</div>
            <div class="stock-stat__label">Total Stock</div>
        </div>
        <div class="stock-stat stock-stat--success">
            <div class="stock-stat__value">{{ number_format($stockStats['available']) }}</div>
            <div class="stock-stat__label">Available</div>
        </div>
        <div class="stock-stat stock-stat--warning">
            <div class="stock-stat__value">{{ number_format($stockStats['reserved']) }}</div>
            <div class="stock-stat__label">Reserved</div>
        </div>
        <div class="stock-stat stock-stat--info">
            <div class="stock-stat__value">{{ number_format($stockStats['sold']) }}</div>
            <div class="stock-stat__label">Sold</div>
        </div>
    </div>

    {{-- Low Stock Alerts --}}
    @if($lowStockVariants->count() > 0)
        <div class="low-stock-section">
            <div class="low-stock-header">
                <h4 class="low-stock-title">⚠️ Low Stock Alerts</h4>
                <span class="low-stock-count">{{ $lowStockVariants->count() }} variant(s) below 5 units</span>
            </div>

            <div class="low-stock-list">
                @foreach($lowStockVariants->take(5) as $variant)
                <div class="low-stock-item">
                    <div class="low-stock-item__info">
                        <div class="low-stock-item__name">{{ $variant->product_name }}</div>
                        <div class="low-stock-item__variant">{{ $variant->variant_name }} • Rp {{ number_format($variant->price, 0, ',', '.') }}</div>
                    </div>
                    <div class="low-stock-item__stock">
                        <span class="stock-badge stock-badge--low">{{ $variant->available_stock }} left</span>
                    </div>
                    <div class="low-stock-item__action">
                        <a href="{{ route('admin.products.edit', $variant->product_id) }}" class="dash-edit-btn dash-edit-btn--sm">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                            Manage
                        </a>
                    </div>
                </div>
                @endforeach
            </div>

            @if($lowStockVariants->count() > 5)
            <div style="text-align: center; padding-top: 12px;">
                <a href="{{ route('admin.products.index') }}" class="dash-link">View all low stock items →</a>
            </div>
            @endif
        </div>
    @else
        <div class="stock-empty-state">
            <div style="font-size:2.5rem;margin-bottom:12px;">✅</div>
            <p style="font-size:1rem;margin-bottom:4px;font-weight:600;">All Stock Levels Good</p>
            <p style="font-size:.85rem;color:#888;">No products are running low on stock</p>
        </div>
    @endif
</div>

{{-- Recent Orders Table --}}
<div class="dash-card">
    <div class="dash-card__header">
        <h3 class="dash-card__title" style="margin-bottom:0;">Recent Orders</h3>
        <a href="{{ route('admin.orders.index') }}" class="dash-link">View all →</a>
    </div>

    @if($recentOrders->count() > 0)
        <div class="dash-table-wrap">
            <table class="dash-table">
                <thead>
                    <tr>
                        <th>Order Number</th>
                        <th>Customer</th>
                        <th>Date</th>
                        <th>Total Amount</th>
                        <th>Status</th>
                        <th style="text-align:right;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($recentOrders as $order)
                    <tr>
                        <td>
                            <span style="font-family: var(--font-heading); font-weight: 600;">{{ $order->order_number }}</span>
                        </td>
                        <td>
                            <div>
                                <div style="font-weight:600;font-size:.9rem;">{{ $order->user->name }}</div>
                                <div class="text-muted" style="font-size:.75rem;">{{ $order->user->email }}</div>
                            </div>
                        </td>
                        <td>
                            <div style="font-size:.85rem;">{{ $order->created_at->format('d M Y') }}</div>
                            <div class="text-muted" style="font-size:.75rem;">{{ $order->created_at->format('H:i') }}</div>
                        </td>
                        <td>
                            <span style="font-weight:700;color:var(--color-coral);">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
                        </td>
                        <td>
                            @switch($order->status)
                                @case('pending')
                                    <span class="badge badge--orange"><span class="dot dot--orange"></span>Pending</span>
                                    @break
                                @case('paid')
                                    <span class="badge badge--blue"><span class="dot dot--blue"></span>Paid</span>
                                    @break
                                @case('completed')
                                    <span class="badge badge--green"><span class="dot dot--green"></span>Completed</span>
                                    @break
                                @case('cancelled')
                                    <span class="badge badge--red"><span class="dot dot--red"></span>Cancelled</span>
                                    @break
                            @endswitch
                        </td>
                        <td style="text-align:right;">
                            <a href="{{ route('admin.orders.show', $order->id) }}" class="dash-edit-btn">
                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                                View
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Mobile view for orders --}}
        <div class="dash-order-cards">
            @foreach($recentOrders as $order)
            <div class="order-card-m">
                <div class="order-card-m__top">
                    <div>
                        <div style="font-weight:700;font-size:.9rem;">{{ $order->order_number }}</div>
                        <div class="text-muted" style="font-size:.75rem;">{{ $order->user->name }}</div>
                    </div>
                    @switch($order->status)
                        @case('pending')
                            <span class="badge badge--orange"><span class="dot dot--orange"></span>Pending</span>
                            @break
                        @case('paid')
                            <span class="badge badge--blue"><span class="dot dot--blue"></span>Paid</span>
                            @break
                        @case('completed')
                            <span class="badge badge--green"><span class="dot dot--green"></span>Completed</span>
                            @break
                        @case('cancelled')
                            <span class="badge badge--red"><span class="dot dot--red"></span>Cancelled</span>
                            @break
                    @endswitch
                </div>
                <div class="order-card-m__meta">
                    <div>
                        <span class="text-muted" style="font-size:.75rem;">Date</span>
                        <div style="font-size:.85rem;">{{ $order->created_at->format('d M Y H:i') }}</div>
                    </div>
                    <div>
                        <span class="text-muted" style="font-size:.75rem;">Amount</span>
                        <div style="font-weight:700;color:var(--color-coral);font-size:.9rem;">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</div>
                    </div>
                    <div style="display:flex;align-items:flex-end;">
                        <a href="{{ route('admin.orders.show', $order->id) }}" class="dash-edit-btn">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                            View
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

    @else
        <div style="text-align:center;padding:40px 20px;color:#888;">
            <div style="font-size:3rem;margin-bottom:16px;">📋</div>
            <p style="font-size:1.1rem;margin-bottom:8px;">No orders yet</p>
            <p style="font-size:.9rem;">Orders will appear here once customers start placing them.</p>
        </div>
    @endif
</div>

@push('styles')
<style>
/* ─── Dashboard Layout ───────────────────────────────────────── */
.dash-welcome         { margin-bottom: 28px; }
.dash-welcome__title  { font-family: var(--font-heading); font-size: 1.7rem; font-weight: 700; margin-bottom: 6px; }
.dash-welcome__sub    { color: #666; font-size: .95rem; }

/* Stats */
.dash-stats {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 16px;
    margin-bottom: 20px;
}
.stat-card {
    background: var(--color-white);
    border: var(--border-width) solid var(--border-color);
    border-radius: 12px;
    padding: 20px;
    box-shadow: var(--shadow-brutal);
    position: relative;
    overflow: hidden;
}
.stat-card__bar   { position: absolute; top: 0; left: 0; width: 100%; height: 4px; }
.stat-card__head  { margin-bottom: 10px; }
.stat-card__icon  { width: 44px; height: 44px; border: 2px solid var(--border-color); border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 1.4rem; }
.stat-card__value { font-family: var(--font-heading); font-size: 1.5rem; font-weight: 700; margin-bottom: 2px; line-height: 1.2; }
.stat-card__label { font-size: .85rem; color: #666; }

/* Order Stats */
.order-stats {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 16px;
    margin-bottom: 28px;
}
.order-stat-card {
    background: var(--color-white);
    border: var(--border-width) solid var(--border-color);
    border-radius: 10px;
    padding: 16px;
    box-shadow: var(--shadow-brutal);
    text-align: center;
}
.order-stat-card__label { 
    font-size: .8rem; 
    color: #666; 
    margin-bottom: 8px;
    font-weight: 600;
}
.order-stat-card__value { 
    font-family: var(--font-heading); 
    font-size: 2rem; 
    font-weight: 700;
    line-height: 1;
}

/* Charts Section */
.dash-charts {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 20px;
    margin-bottom: 28px;
}

/* Card container */
.dash-card         { background: var(--color-white); border: var(--border-width) solid var(--border-color); border-radius: 12px; padding: 24px; box-shadow: var(--shadow-brutal); }
.dash-card__header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
.dash-card__title  { font-family: var(--font-heading); font-size: 1.2rem; font-weight: 700; margin-bottom: 20px; }

/* Table */
.dash-table-wrap   { overflow-x: auto; }
.dash-table        { width: 100%; border-collapse: collapse; font-size: .88rem; }
.dash-table th     { text-align: left; padding: 10px 10px; font-family: var(--font-heading); font-weight: 700; font-size: .78rem; text-transform: uppercase; color: #777; border-bottom: 2px solid var(--border-color); }
.dash-table td     { padding: 14px 10px; border-bottom: 1px solid #eee; vertical-align: middle; }
.dash-table tr:last-child td { border-bottom: none; }

/* Badges */
.badge         { display: inline-flex; align-items: center; gap: 5px; padding: 4px 10px; border: 2px solid var(--border-color); border-radius: 50px; font-size: .72rem; font-weight: 700; text-transform: uppercase; }
.badge--green  { background: var(--color-pastel-green); }
.badge--blue   { background: var(--color-pastel-blue); }
.badge--orange { background: var(--color-pastel-yellow); }
.badge--red    { background: #FFB5B5; }
.dot           { width: 6px; height: 6px; border-radius: 50%; flex-shrink: 0; }
.dot--green    { background: #4caf50; }
.dot--blue     { background: #2196f3; }
.dot--orange   { background: #ff9800; }
.dot--red      { background: #f44336; }

/* Edit button */
.dash-edit-btn { display: inline-flex; align-items: center; gap: 5px; padding: 6px 12px; background: var(--color-white); border: 2px solid var(--border-color); border-radius: 7px; font-size: .82rem; font-weight: 600; text-decoration: none; color: var(--color-black); box-shadow: 2px 2px 0 var(--color-black); transition: all .2s; white-space: nowrap; }
.dash-edit-btn:hover { transform: translate(1px,1px); box-shadow: 1px 1px 0 var(--color-black); }

/* Misc */
.dash-link    { font-size: .85rem; font-weight: 600; color: var(--color-coral); text-decoration: none; }
.text-muted   { color: #888; }

/* ─── Stock Overview Widget ─────────────────────────────────── */
.stock-overview {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 16px;
    margin-bottom: 24px;
    padding-bottom: 24px;
    border-bottom: 2px solid var(--border-color);
}

.stock-stat {
    text-align: center;
    padding: 16px;
    background: #f9f9f9;
    border: 2px solid var(--border-color);
    border-radius: 10px;
    box-shadow: 3px 3px 0 var(--color-black);
}

.stock-stat--success { background: var(--color-pastel-green); }
.stock-stat--warning { background: var(--color-pastel-yellow); }
.stock-stat--info { background: var(--color-pastel-blue); }

.stock-stat__value {
    font-family: var(--font-heading);
    font-size: 2rem;
    font-weight: 700;
    line-height: 1;
    margin-bottom: 6px;
}

.stock-stat__label {
    font-size: .8rem;
    color: #666;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

/* Low Stock Section */
.low-stock-section {
    margin-top: 24px;
}

.low-stock-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 16px;
}

.low-stock-title {
    font-family: var(--font-heading);
    font-size: 1.1rem;
    font-weight: 700;
    margin: 0;
}

.low-stock-count {
    font-size: .8rem;
    color: #666;
    font-weight: 600;
}

.low-stock-list {
    display: flex;
    flex-direction: column;
    gap: 10px;
}

.low-stock-item {
    display: grid;
    grid-template-columns: 1fr auto auto;
    gap: 16px;
    align-items: center;
    padding: 14px;
    background: white;
    border: 2px solid var(--border-color);
    border-radius: 8px;
    box-shadow: 2px 2px 0 var(--color-black);
    transition: all .2s;
}

.low-stock-item:hover {
    transform: translate(-1px, -1px);
    box-shadow: 3px 3px 0 var(--color-black);
}

.low-stock-item__info {
    min-width: 0;
}

.low-stock-item__name {
    font-weight: 700;
    font-size: .9rem;
    margin-bottom: 4px;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.low-stock-item__variant {
    font-size: .8rem;
    color: #666;
}

.low-stock-item__stock {
    flex-shrink: 0;
}

.stock-badge {
    display: inline-block;
    padding: 6px 12px;
    border: 2px solid var(--border-color);
    border-radius: 20px;
    font-size: .75rem;
    font-weight: 700;
    text-transform: uppercase;
    white-space: nowrap;
}

.stock-badge--low {
    background: #FFB5B5;
    color: #d32f2f;
}

.low-stock-item__action {
    flex-shrink: 0;
}

.dash-edit-btn--sm {
    padding: 6px 10px;
    font-size: .78rem;
}

/* Stock Empty State */
.stock-empty-state {
    text-align: center;
    padding: 40px 20px;
}

/* Mobile order cards (hidden on desktop) */
.dash-order-cards { display: none; }
.order-card-m { border: 2px solid var(--border-color); border-radius: 10px; padding: 14px; margin-bottom: 12px; }
.order-card-m:last-child { margin-bottom: 0; }
.order-card-m__top  { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 12px; }
.order-card-m__meta { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 10px; }

/* ─── Responsive Breakpoints ─────────────────────────────────── */
@media (max-width: 1100px) {
    .dash-stats { grid-template-columns: repeat(2, 1fr); }
    .dash-charts { grid-template-columns: 1fr; }
    .stock-overview { grid-template-columns: repeat(2, 1fr); }
}

@media (max-width: 768px) {
    .dash-welcome__title { font-size: 1.3rem; }
    .dash-stats  { grid-template-columns: repeat(2, 1fr); gap: 12px; }
    .order-stats { grid-template-columns: repeat(2, 1fr); gap: 12px; }
    .stat-card   { padding: 16px; }
    .stat-card__value { font-size: 1.4rem; }
    .dash-charts { grid-template-columns: 1fr; }

    /* Stock widget mobile */
    .stock-overview { grid-template-columns: repeat(2, 1fr); gap: 12px; }
    .stock-stat__value { font-size: 1.6rem; }
    .low-stock-item { 
        grid-template-columns: 1fr; 
        gap: 12px; 
    }
    .low-stock-item__info { order: 1; }
    .low-stock-item__stock { order: 2; justify-self: start; }
    .low-stock-item__action { order: 3; justify-self: start; }

    /* Hide table, show cards */
    .dash-table-wrap    { display: none; }
    .dash-order-cards { display: block; }
    .order-card-m__meta { grid-template-columns: 1fr 1fr; }
    .order-card-m__meta > div:last-child { grid-column: 1 / -1; justify-self: start; }
}

@media (max-width: 480px) {
    .dash-stats  { grid-template-columns: 1fr 1fr; gap: 10px; }
    .order-stats { grid-template-columns: 1fr 1fr; gap: 10px; }
    .stat-card__value { font-size: 1.2rem; }
    .stat-card__icon  { width: 36px; height: 36px; font-size: 1.1rem; }
    .order-card-m__meta { grid-template-columns: 1fr 1fr; }
    
    /* Stock widget small mobile */
    .stock-overview { grid-template-columns: 1fr 1fr; gap: 10px; }
    .stock-stat { padding: 12px; }
    .stock-stat__value { font-size: 1.4rem; }
    .low-stock-header { flex-direction: column; align-items: flex-start; gap: 8px; }
    .low-stock-item__name { white-space: normal; }
}
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Daily Sales Chart
    const dailySalesCtx = document.getElementById('dailySalesChart');
    if (dailySalesCtx) {
        const dailySalesData = @json($dailySales);
        
        new Chart(dailySalesCtx, {
            type: 'line',
            data: {
                labels: dailySalesData.map(item => {
                    const date = new Date(item.date);
                    return date.toLocaleDateString('id-ID', { day: 'numeric', month: 'short' });
                }),
                datasets: [{
                    label: 'Sales (Rp)',
                    data: dailySalesData.map(item => item.total),
                    borderColor: 'rgb(255, 107, 107)',
                    backgroundColor: 'rgba(255, 107, 107, 0.1)',
                    borderWidth: 3,
                    fill: true,
                    tension: 0.4,
                    pointRadius: 4,
                    pointHoverRadius: 6,
                    pointBackgroundColor: 'rgb(255, 107, 107)',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        backgroundColor: 'rgba(0, 0, 0, 0.8)',
                        padding: 12,
                        titleFont: {
                            size: 13,
                            weight: 'bold'
                        },
                        bodyFont: {
                            size: 12
                        },
                        callbacks: {
                            label: function(context) {
                                return 'Rp ' + context.parsed.y.toLocaleString('id-ID');
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return 'Rp ' + (value / 1000).toFixed(0) + 'k';
                            }
                        },
                        grid: {
                            color: 'rgba(0, 0, 0, 0.05)'
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });
    }

    // Best Selling Products Chart
    const bestSellingCtx = document.getElementById('bestSellingChart');
    if (bestSellingCtx) {
        const bestSellingData = @json($bestSellingProducts);
        
        new Chart(bestSellingCtx, {
            type: 'bar',
            data: {
                labels: bestSellingData.map(item => item.product_name.length > 20 ? item.product_name.substring(0, 20) + '...' : item.product_name),
                datasets: [{
                    label: 'Units Sold',
                    data: bestSellingData.map(item => item.total_quantity),
                    backgroundColor: [
                        'rgba(255, 107, 107, 0.8)',
                        'rgba(135, 207, 235, 0.8)',
                        'rgba(255, 215, 186, 0.8)',
                        'rgba(186, 216, 255, 0.8)',
                        'rgba(198, 190, 255, 0.8)',
                        'rgba(255, 196, 196, 0.8)',
                        'rgba(169, 255, 184, 0.8)',
                        'rgba(255, 255, 186, 0.8)',
                        'rgba(255, 186, 215, 0.8)',
                        'rgba(186, 255, 255, 0.8)',
                    ],
                    borderColor: '#000',
                    borderWidth: 2,
                    borderRadius: 6,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        backgroundColor: 'rgba(0, 0, 0, 0.8)',
                        padding: 12,
                        titleFont: {
                            size: 13,
                            weight: 'bold'
                        },
                        bodyFont: {
                            size: 12
                        },
                        callbacks: {
                            label: function(context) {
                                const item = bestSellingData[context.dataIndex];
                                return [
                                    'Units: ' + item.total_quantity,
                                    'Revenue: Rp ' + item.total_revenue.toLocaleString('id-ID')
                                ];
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1
                        },
                        grid: {
                            color: 'rgba(0, 0, 0, 0.05)'
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });
    }
});
</script>
@endpush

@endsection
