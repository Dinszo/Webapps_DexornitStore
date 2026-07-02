@extends('customer.layouts.customer')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')

<div class="dash-welcome">
    <div>
        <h2 class="dash-welcome__title">Welcome back, {{ Auth::user()->name }}! 👋</h2>
        <p class="dash-welcome__sub">Here's your order summary and account overview.</p>
    </div>
</div>

{{-- Statistics Cards --}}
<div class="dash-stats">
    @php
        $cards = [
            [
                'label' => 'Total Orders',
                'value' => $totalOrders,
                'color' => 'var(--color-pastel-blue)',
                'icon' => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>'
            ],
            [
                'label' => 'Total Spent',
                'value' => 'Rp ' . number_format($totalSpent, 0, ',', '.'),
                'color' => 'var(--color-coral)',
                'icon' => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>'
            ],
            [
                'label' => 'Pending Orders',
                'value' => $orderCounts['pending'],
                'color' => 'var(--color-pastel-yellow)',
                'icon' => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>'
            ],
            [
                'label' => 'Completed Orders',
                'value' => $orderCounts['completed'],
                'color' => 'var(--color-pastel-green)',
                'icon' => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>'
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

{{-- Spending Chart --}}
<div class="dash-charts">
    <div class="dash-card">
        <h3 class="dash-card__title">My Spending (Last 6 Months)</h3>
        <canvas id="spendingChart" style="max-height: 300px;"></canvas>
    </div>
</div>

{{-- Recent Orders Table --}}
<div class="dash-card">
    <div class="dash-card__header">
        <h3 class="dash-card__title" style="margin-bottom:0;">Recent Orders</h3>
        <a href="{{ route('customer.orders.index') }}" class="dash-link">View all →</a>
    </div>

    @if($recentOrders->count() > 0)
        <div class="dash-table-wrap">
            <table class="dash-table">
                <thead>
                    <tr>
                        <th>Order Number</th>
                        <th>Date</th>
                        <th>Items</th>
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
                            <div style="font-size:.85rem;">{{ $order->created_at->format('d M Y') }}</div>
                            <div class="text-muted" style="font-size:.75rem;">{{ $order->created_at->format('H:i') }}</div>
                        </td>
                        <td>
                            <div style="font-size:.85rem;">{{ $order->items->count() }} item(s)</div>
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
                            <a href="{{ route('customer.orders.show', $order->order_number) }}" class="dash-edit-btn">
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
                        <div class="text-muted" style="font-size:.75rem;">{{ $order->items->count() }} item(s)</div>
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
                        <a href="{{ route('customer.orders.show', $order->order_number) }}" class="dash-edit-btn">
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
            <p style="font-size:.9rem;margin-bottom:20px;">Start shopping to see your orders here.</p>
            <a href="{{ route('home') }}#products" class="dash-edit-btn" style="display:inline-flex;">
                Browse Products →
            </a>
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
    grid-template-columns: 1fr;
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
}

@media (max-width: 768px) {
    .dash-welcome__title { font-size: 1.3rem; }
    .dash-stats  { grid-template-columns: repeat(2, 1fr); gap: 12px; }
    .order-stats { grid-template-columns: repeat(2, 1fr); gap: 12px; }
    .stat-card   { padding: 16px; }
    .stat-card__value { font-size: 1.4rem; }
    .dash-charts { grid-template-columns: 1fr; }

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
}
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Spending Chart
    const spendingCtx = document.getElementById('spendingChart');
    if (spendingCtx) {
        const spendingData = @json($monthlySpending);
        
        new Chart(spendingCtx, {
            type: 'line',
            data: {
                labels: spendingData.map(item => {
                    const [year, month] = item.month.split('-');
                    const date = new Date(year, month - 1);
                    return date.toLocaleDateString('id-ID', { month: 'short', year: 'numeric' });
                }),
                datasets: [{
                    label: 'Spending (Rp)',
                    data: spendingData.map(item => item.total),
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
});
</script>
@endpush

@endsection
