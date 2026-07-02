@extends('admin.layouts.admin')

@section('title', 'Order Management')
@section('page-title', 'Orders')

@section('content')

<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:24px; flex-wrap:wrap; gap:12px;">
    <p style="color:#666; font-size:0.95rem;">
        View and manage customer orders, update statuses, and resend deliveries.
    </p>
</div>

<!-- Filters -->
<form method="GET" action="{{ route('admin.orders.index') }}" style="background:var(--color-white); border:var(--border-width) solid var(--border-color); border-radius:14px; padding:20px; margin-bottom:24px; box-shadow:var(--shadow-brutal);">
    <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(200px, 1fr)); gap:16px; margin-bottom:16px;">
        <div>
            <label style="display:block; font-weight:600; font-size:0.85rem; margin-bottom:6px; color:#555;">Status</label>
            <select name="status" style="width:100%; padding:10px 12px; border:2px solid var(--border-color); border-radius:8px; font-family:var(--font-body); background:var(--color-cream);" onchange="this.form.submit()">
                <option value="">All Status</option>
                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="paid" {{ request('status') == 'paid' ? 'selected' : '' }}>Paid</option>
                <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
            </select>
        </div>

        <div>
            <label style="display:block; font-weight:600; font-size:0.85rem; margin-bottom:6px; color:#555;">Search</label>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Order number or customer name..." style="width:100%; padding:10px 12px; border:2px solid var(--border-color); border-radius:8px; font-family:var(--font-body); background:var(--color-cream);">
        </div>
    </div>
    
    <div style="display:flex; gap:12px;">
        <button type="submit" class="admin-header__btn admin-header__btn--secondary" style="padding:8px 16px; font-size:0.85rem;">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/>
            </svg>
            Filter
        </button>
        @if(request()->hasAny(['status', 'search']))
            <a href="{{ route('admin.orders.index') }}" class="admin-header__btn admin-header__btn--secondary" style="padding:8px 16px; font-size:0.85rem; text-decoration:none;">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>
                </svg>
                Clear
            </a>
        @endif
    </div>
</form>

<!-- Orders Table -->
<div style="background:var(--color-white); border:var(--border-width) solid var(--border-color); border-radius:14px; overflow:hidden; box-shadow:var(--shadow-brutal);">
    <div style="overflow-x:auto;">
        <table style="width:100%; border-collapse:collapse;">
            <thead style="background:var(--color-pastel-blue);">
                <tr>
                    <th style="padding:16px; text-align:left; font-family:var(--font-heading); font-weight:700; border-bottom:var(--border-width) solid var(--border-color);">Order Number</th>
                    <th style="padding:16px; text-align:left; font-family:var(--font-heading); font-weight:700; border-bottom:var(--border-width) solid var(--border-color);">Customer</th>
                    <th style="padding:16px; text-align:left; font-family:var(--font-heading); font-weight:700; border-bottom:var(--border-width) solid var(--border-color);">Date</th>
                    <th style="padding:16px; text-align:right; font-family:var(--font-heading); font-weight:700; border-bottom:var(--border-width) solid var(--border-color);">Total Amount</th>
                    <th style="padding:16px; text-align:center; font-family:var(--font-heading); font-weight:700; border-bottom:var(--border-width) solid var(--border-color);">Status</th>
                    <th style="padding:16px; text-align:center; font-family:var(--font-heading); font-weight:700; border-bottom:var(--border-width) solid var(--border-color);">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                    <tr style="border-bottom:2px solid var(--color-cream);">
                        <td style="padding:14px 16px; font-weight:600; font-family:monospace;">
                            {{ $order->order_number }}
                        </td>
                        <td style="padding:14px 16px;">
                            <div style="font-weight:600;">{{ $order->user->name }}</div>
                            <div style="font-size:0.85rem; color:#666;">{{ $order->user->email }}</div>
                        </td>
                        <td style="padding:14px 16px; font-size:0.9rem;">
                            {{ $order->created_at->format('d M Y') }}<br>
                            <span style="color:#666; font-size:0.85rem;">{{ $order->created_at->format('H:i') }}</span>
                        </td>
                        <td style="padding:14px 16px; text-align:right; font-weight:600; font-size:1.05rem;">
                            Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                        </td>
                        <td style="padding:14px 16px; text-align:center;">
                            @php
                                $statusColors = [
                                    'pending' => 'var(--color-pastel-yellow)',
                                    'paid' => 'var(--color-pastel-blue)',
                                    'completed' => 'var(--color-pastel-green)',
                                    'cancelled' => '#FFB5B5'
                                ];
                            @endphp
                            <span style="padding:6px 12px; background:{{ $statusColors[$order->status] ?? '#DDD' }}; border:2px solid var(--border-color); border-radius:6px; font-size:0.8rem; font-weight:600; text-transform:uppercase;">
                                {{ $order->status }}
                            </span>
                        </td>
                        <td style="padding:14px 16px; text-align:center;">
                            <a href="{{ route('admin.orders.show', $order) }}" style="padding:6px 12px; background:var(--color-pastel-purple); border:2px solid var(--border-color); border-radius:6px; font-size:0.85rem; font-weight:600; text-decoration:none; color:var(--color-black); display:inline-block;">
                                View Details
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="padding:40px; text-align:center; color:#999;">
                            <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" style="margin:0 auto 12px;">
                                <circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/>
                            </svg>
                            <p style="font-weight:600; margin-bottom:4px;">No orders found</p>
                            <p style="font-size:0.9rem;">Try adjusting your filters or wait for new orders.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Pagination -->
@if($orders->hasPages())
    <div style="margin-top:24px;">
        {{ $orders->links() }}
    </div>
@endif

@endsection
