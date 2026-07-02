@extends('customer.layouts.customer')

@section('title', 'My Orders')
@section('page-title', 'My Orders')

@section('content')

<div class="dash-welcome">
    <div>
        <h2 class="dash-welcome__title">My Orders 📋</h2>
        <p class="dash-welcome__sub">View and manage all your orders here.</p>
    </div>
</div>

<div>
        @if(session('success'))
            <div style="background: #efe; border: 2px solid #393; border-radius: var(--border-radius); padding: 16px; margin-bottom: 24px; color: #393; font-weight: 600;">
                ✅ {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div style="background: #fee; border: 2px solid #c33; border-radius: var(--border-radius); padding: 16px; margin-bottom: 24px; color: #c33; font-weight: 600;">
                ❌ {{ session('error') }}
            </div>
        @endif

        <!-- Action Buttons -->
        <div style="display: flex; gap: 12px; margin-bottom: 24px; flex-wrap: wrap;">
            <a href="{{ route('home') }}#products" class="admin-header__btn admin-header__btn--secondary">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 01-8 0"/></svg>
                Browse Products
            </a>
        </div>

        <!-- Search Form -->
        <div class="dash-card" style="margin-bottom: 24px; padding: 20px;">
            <form method="GET" action="{{ route('customer.orders.index') }}" style="display: flex; gap: 12px; flex-wrap: wrap; align-items: flex-end;">
                @if($status)
                    <input type="hidden" name="status" value="{{ $status }}">
                @endif
                <div style="flex: 1; min-width: 250px;">
                    <label style="display: block; font-weight: 600; margin-bottom: 8px; font-size: 0.85rem; color: #666;">Search Orders</label>
                    <input 
                        type="text" 
                        name="search" 
                        value="{{ $search ?? '' }}" 
                        placeholder="Search by order number or product name..."
                        style="width: 100%; padding: 10px 14px; border: 2px solid var(--border-color); border-radius: 8px; font-size: 0.95rem; font-family: var(--font-body);"
                    >
                </div>
                <button type="submit" class="admin-header__btn">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg>
                    Search
                </button>
                @if($search)
                    <a href="{{ route('customer.orders.index', array_filter(['status' => $status])) }}" class="admin-header__btn admin-header__btn--secondary">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                        Clear
                    </a>
                @endif
            </form>
        </div>

        <!-- Status Filter -->
        <div style="margin-bottom: 24px; display: flex; flex-wrap: wrap; gap: 8px;">
            <a href="{{ route('customer.orders.index', array_filter(['search' => $search])) }}" 
               class="badge {{ !$status ? 'badge--green' : '' }}" style="cursor: pointer; padding: 6px 14px;">
                All
            </a>
            <a href="{{ route('customer.orders.index', array_filter(['status' => 'pending', 'search' => $search])) }}" 
               class="badge {{ $status === 'pending' ? 'badge--orange' : '' }}" style="cursor: pointer; padding: 6px 14px;">
                <span class="dot dot--orange"></span>Pending
            </a>
            <a href="{{ route('customer.orders.index', array_filter(['status' => 'paid', 'search' => $search])) }}" 
               class="badge {{ $status === 'paid' ? 'badge--blue' : '' }}" style="cursor: pointer; padding: 6px 14px;">
                <span class="dot dot--blue"></span>Paid
            </a>
            <a href="{{ route('customer.orders.index', array_filter(['status' => 'completed', 'search' => $search])) }}" 
               class="badge {{ $status === 'completed' ? 'badge--green' : '' }}" style="cursor: pointer; padding: 6px 14px;">
                <span class="dot dot--green"></span>Completed
            </a>
            <a href="{{ route('customer.orders.index', array_filter(['status' => 'cancelled', 'search' => $search])) }}" 
               class="badge {{ $status === 'cancelled' ? 'badge--red' : '' }}" style="cursor: pointer; padding: 6px 14px;">
                <span class="dot dot--red"></span>Cancelled
            </a>
        </div>

        <!-- Active Filters Info -->
        @if($search || $status)
            <div class="dash-card" style="margin-bottom: 24px; padding: 16px; background: var(--color-pastel-blue);">
                <div style="display: flex; align-items: center; gap: 12px; flex-wrap: wrap;">
                    <strong>Active Filters:</strong>
                    @if($status)
                        <span class="badge badge--blue">
                            Status: {{ ucfirst($status) }}
                        </span>
                    @endif
                    @if($search)
                        <span class="badge badge--blue">
                            Search: "{{ $search }}"
                        </span>
                    @endif
                    <a href="{{ route('customer.orders.index') }}" style="margin-left: auto; font-weight: 600; text-decoration: underline;">
                        Clear All
                    </a>
                </div>
            </div>
        @endif

        <!-- Orders List -->
        @if($orders->count() > 0)
            {{-- Desktop Table View --}}
            <div class="dash-card">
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
                            @foreach($orders as $order)
                            <tr>
                                <td>
                                    <span style="font-family: var(--font-heading); font-weight: 600;">
                                        {{ $order->order_number }}
                                    </span>
                                </td>

                                <td>
                                    <div style="font-size:.85rem;">
                                        {{ $order->created_at->format('d M Y') }}
                                    </div>
                                    <div class="text-muted" style="font-size:.75rem;">
                                        {{ $order->created_at->format('H:i') }}
                                    </div>
                                </td>

                                <td>
                                    <div style="font-size:.85rem;">
                                        {{ $order->items->sum('quantity') }} item(s)
                                    </div>
                                </td>

                                <td>
                                    <span style="font-weight:700;color:var(--color-coral);">
                                        Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                                    </span>
                                </td>

                                <td>
                                    @switch($order->status)
                                        @case('pending')
                                            <span class="badge badge--orange">
                                                <span class="dot dot--orange"></span>
                                                Pending
                                            </span>
                                            @break

                                        @case('paid')
                                            <span class="badge badge--blue">
                                                <span class="dot dot--blue"></span>
                                                Paid
                                            </span>
                                            @break

                                        @case('completed')
                                            <span class="badge badge--green">
                                                <span class="dot dot--green"></span>
                                                Completed
                                            </span>
                                            @break

                                        @case('cancelled')
                                            <span class="badge badge--red">
                                                <span class="dot dot--red"></span>
                                                Cancelled
                                            </span>
                                            @break

                                        @default
                                            <span class="badge">
                                                {{ ucfirst($order->status) }}
                                            </span>
                                    @endswitch
                                </td>

                                <td style="text-align:right;">
                                    <a href="{{ route('customer.orders.show', $order->order_number) }}" class="dash-edit-btn">
                                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                                            <circle cx="12" cy="12" r="3"/>
                                        </svg>
                                        View
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                    </table>
                </div>
            </div>
        @else
            <div class="dash-card" style="text-align:center;padding:40px 20px;">
                <div style="font-size:3rem;margin-bottom:16px;">📋</div>
                <p style="font-size:1.1rem;margin-bottom:8px;">
                    @if($search)
                        No orders found
                    @else
                        No orders yet
                    @endif
                </p>
                <p style="font-size:.9rem;margin-bottom:20px;color:#888;">
                    @if($search)
                        No orders match your search "{{ $search }}"
                        @if($status)
                            with status "{{ $status }}"
                        @endif
                    @elseif($status)
                        No orders with status "{{ $status }}"
                    @else
                        Start shopping to see your orders here.
                    @endif
                </p>
                <a href="{{ route('customer.orders.create') }}" class="admin-header__btn">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                    Create First Order
                </a>
            </div>
        @endif
</div>

@push('styles')
<style>
/* ─── Dashboard Layout ───────────────────────────────────────── */
.dash-welcome         { margin-bottom: 28px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px; }
.dash-welcome__title  { font-family: var(--font-heading); font-size: 1.7rem; font-weight: 700; margin-bottom: 6px; }
.dash-welcome__sub    { color: #666; font-size: .95rem; }

/* Card container */
.dash-card         { background: var(--color-white); border: var(--border-width) solid var(--border-color); border-radius: 12px; padding: 24px; box-shadow: var(--shadow-brutal); margin-bottom: 20px; }

/* Table */
.dash-table-wrap   { overflow-x: auto; }
.dash-table        { width: 100%; border-collapse: collapse; font-size: .88rem; }
.dash-table th     { text-align: left; padding: 10px 10px; font-family: var(--font-heading); font-weight: 700; font-size: .78rem; text-transform: uppercase; color: #777; border-bottom: 2px solid var(--border-color); }
.dash-table td     { padding: 14px 10px; border-bottom: 1px solid #eee; vertical-align: middle; }
.dash-table tr:last-child td { border-bottom: none; }

/* Badges */
.badge         { display: inline-flex; align-items: center; gap: 5px; padding: 4px 10px; border: 2px solid var(--border-color); border-radius: 50px; font-size: .72rem; font-weight: 700; text-transform: uppercase; text-decoration: none; color: var(--color-black); }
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
.text-muted   { color: #888; }

@media (max-width: 768px) {
    .dash-welcome { flex-direction: column; align-items: flex-start; }
    .dash-welcome__title { font-size: 1.3rem; }
}
</style>
@endpush

@endsection
