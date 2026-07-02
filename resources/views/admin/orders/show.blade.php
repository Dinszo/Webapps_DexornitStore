@extends('admin.layouts.admin')

@section('title', 'Order Details - ' . ($order->order_number ?? 'Unknown'))
@section('page-title', 'Order Details')

@section('content')

<div style="margin-bottom:24px;">
    <a href="{{ route('admin.orders.index') }}" style="display:inline-flex; align-items:center; gap:8px; padding:8px 16px; background:var(--color-cream); border:2px solid var(--border-color); border-radius:8px; font-weight:600; text-decoration:none; color:var(--color-black);">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/>
        </svg>
        Back to Orders
    </a>
</div>

<!-- Order Header -->
<div style="background:var(--color-white); border:var(--border-width) solid var(--border-color); border-radius:14px; padding:24px; margin-bottom:24px; box-shadow:var(--shadow-brutal);">
    <div style="display:flex; justify-content:space-between; align-items:start; flex-wrap:wrap; gap:16px; margin-bottom:20px;">
        <div>
            <h2 style="font-family:var(--font-heading); font-size:1.8rem; margin-bottom:8px;">{{ $order->order_number ?? 'Unknown Order' }}</h2>
            <p style="color:#666; font-size:0.95rem;">Order placed on {{ $order->created_at?->format('d M Y, H:i') ?? '-' }}</p>
        </div>
        <div>
            @php
                $statusColors = [
                    'pending' => 'var(--color-pastel-yellow)',
                    'paid' => 'var(--color-pastel-blue)',
                    'completed' => 'var(--color-pastel-green)',
                    'cancelled' => '#FFB5B5'
                ];
            @endphp
            <span style="padding:10px 20px; background:{{ $statusColors[$order->status] ?? '#DDD' }}; border:2px solid var(--border-color); border-radius:8px; font-size:0.95rem; font-weight:700; text-transform:uppercase; display:inline-block;">
                {{ $order->status ?? 'Unknown' }}
            </span>
        </div>
    </div>

    <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(250px, 1fr)); gap:20px;">
        <div>
            <h3 style="font-family:var(--font-heading); font-size:1.1rem; margin-bottom:8px; color:#555;">Customer Information</h3>
            <p style="font-weight:600; margin-bottom:4px;">{{ $order->user?->name ?? 'Unknown Customer' }}</p>
            <p style="color:#666; font-size:0.9rem;">{{ $order->user?->email ?? '-' }}</p>
        </div>
        
        <div>
            <h3 style="font-family:var(--font-heading); font-size:1.1rem; margin-bottom:8px; color:#555;">Order Total</h3>
            <p style="font-size:1.8rem; font-weight:700; color:var(--color-black);">Rp {{ number_format($order->total_amount ?? 0, 0, ',', '.') }}</p>
        </div>
        
        @if($order->payment)
        <div>
            <h3 style="font-family:var(--font-heading); font-size:1.1rem; margin-bottom:8px; color:#555;">Payment Status</h3>
            <p style="font-weight:600; margin-bottom:4px; text-transform:capitalize;">{{ $order->payment?->status ?? '-' }}</p>
            @if($order->payment?->paid_at)
                <p style="color:#666; font-size:0.9rem;">Paid on {{ $order->payment->paid_at->format('d M Y, H:i') }}</p>
            @endif
        </div>
        @endif
    </div>
</div>

<!-- Order Items -->
<div style="background:var(--color-white); border:var(--border-width) solid var(--border-color); border-radius:14px; padding:24px; margin-bottom:24px; box-shadow:var(--shadow-brutal);">
    <h3 style="font-family:var(--font-heading); font-size:1.3rem; margin-bottom:16px;">Order Items</h3>
    
    <div style="overflow-x:auto;">
        <table style="width:100%; border-collapse:collapse;">
            <thead style="background:var(--color-cream);">
                <tr>
                    <th style="padding:12px; text-align:left; font-weight:700; border-bottom:2px solid var(--border-color);">Product</th>
                    <th style="padding:12px; text-align:center; font-weight:700; border-bottom:2px solid var(--border-color);">Quantity</th>
                    <th style="padding:12px; text-align:right; font-weight:700; border-bottom:2px solid var(--border-color);">Price</th>
                    <th style="padding:12px; text-align:right; font-weight:700; border-bottom:2px solid var(--border-color);">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->items ?? [] as $item)
                    <tr style="border-bottom:1px solid var(--color-cream);">
                        <td style="padding:12px;">
                            <div style="font-weight:600;">{{ $item->variant?->product?->name ?? 'Unknown Product' }}</div>
                            <div style="font-size:0.85rem; color:#666;">{{ $item->variant?->variant_name ?? 'Unknown Variant' }}</div>
                        </td>
                        <td style="padding:12px; text-align:center;">{{ $item->quantity ?? 0 }}</td>
                        <td style="padding:12px; text-align:right;">Rp {{ number_format($item->price ?? 0, 0, ',', '.') }}</td>
                        <td style="padding:12px; text-align:right; font-weight:600;">Rp {{ number_format($item->subtotal ?? 0, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr style="background:var(--color-cream);">
                    <td colspan="3" style="padding:12px; text-align:right; font-weight:700;">Total:</td>
                    <td style="padding:12px; text-align:right; font-weight:700; font-size:1.1rem;">Rp {{ number_format($order->total_amount ?? 0, 0, ',', '.') }}</td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>

<!-- Digital Products Delivered -->
@if($order->delivery?->delivery_content)
<div style="background:var(--color-white); border:var(--border-width) solid var(--border-color); border-radius:14px; padding:24px; margin-bottom:24px; box-shadow:var(--shadow-brutal);">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:16px;">
        <h3 style="font-family:var(--font-heading); font-size:1.3rem;">Digital Products Delivered</h3>
        <p style="color:#666; font-size:0.9rem;">Delivered on {{ $order->delivery?->delivered_at?->format('d M Y, H:i') ?? '-' }}</p>
    </div>
    
    @foreach($order->delivery->delivery_content ?? [] as $content)
        <div style="background:var(--color-cream); border:2px solid var(--border-color); border-radius:10px; padding:16px; margin-bottom:12px;">
            <div style="font-weight:600; margin-bottom:8px;">{{ $content['product_name'] ?? '-' }} - {{ $content['variant_name'] ?? '-' }}</div>
            <div style="font-size:0.9rem; color:#666; margin-bottom:12px;">Quantity: {{ $content['quantity'] ?? 0 }}</div>
            
            <div style="background:var(--color-white); border:2px solid var(--border-color); border-radius:8px; padding:12px;">
                @foreach($content['digital_stocks'] ?? [] as $stock)
                    <div style="display:flex; gap:12px; padding:8px 0; border-bottom:1px solid var(--color-cream); font-family:monospace; font-size:0.9rem;">
                        <span style="padding:4px 8px; background:var(--color-pastel-purple); border:2px solid var(--border-color); border-radius:4px; font-size:0.75rem; font-weight:600;">
                            {{ ucfirst(str_replace('_', ' ', $stock['content_type'] ?? 'unknown')) }}
                        </span>
                        <span style="flex:1; word-break:break-all;">{{ $stock['content_value'] ?? '-' }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    @endforeach
</div>
@endif

<!-- Action Buttons --> 
    <div style="display:flex; gap:12px; flex-wrap:wrap;">
        @if($order->status === 'paid')
            <form method="POST" action="{{ route('admin.orders.update-status', $order) }}" style="display:inline;" onsubmit="return confirm('Mark this order as completed?');">
                @csrf
                @method('PATCH')
                <input type="hidden" name="status" value="completed">
                <button type="submit" style="padding:12px 20px; background:var(--color-pastel-green); border:2px solid var(--border-color); border-radius:8px; font-weight:600; cursor:pointer; font-family:var(--font-body);">
                    Mark as Completed
                </button>
            </form>
        @endif

        @if(in_array($order->status, ['pending', 'paid']))
            <form method="POST" action="{{ route('admin.orders.update-status', $order) }}" style="display:inline;" onsubmit="return confirm('Cancel this order? Reserved stock will be released.');">
                @csrf
                @method('PATCH')
                <input type="hidden" name="status" value="cancelled">
                <button type="submit" style="padding:12px 20px; background:#FFB5B5; border:2px solid var(--border-color); border-radius:8px; font-weight:600; cursor:pointer; font-family:var(--font-body);">
                    Cancel Order
                </button>
            </form>
        @endif
    </div>
</div>

@endsection