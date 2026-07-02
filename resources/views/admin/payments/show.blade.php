@extends('admin.layouts.admin')

@section('title', 'Payment Details')
@section('page-title', 'Payment Details')

@section('content')

<div style="margin-bottom: 20px;">
    <a href="{{ route('admin.payments.index') }}" class="back-btn">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/>
        </svg>
        Back to Payments
    </a>
</div>

<div class="detail-grid">
    <!-- Payment Information -->
    <div class="dash-card">
        <h3 class="dash-card__title" style="margin-bottom: 20px;">Payment Information</h3>
        
        <div class="detail-row">
            <span class="detail-label">Payment ID</span>
            <span class="detail-value">#{{ $payment->id }}</span>
        </div>

        <div class="detail-row">
            <span class="detail-label">Amount</span>
            <span class="detail-value" style="font-weight:700;color:var(--color-coral);font-size:1.3rem;">
                Rp {{ number_format($payment->amount, 0, ',', '.') }}
            </span>
        </div>

        <div class="detail-row">
            <span class="detail-label">Payment Method</span>
            <span class="detail-value">
                <span class="badge" style="background:var(--color-pastel-blue);">
                    {{ strtoupper(str_replace('_', ' ', $payment->payment_method)) }}
                </span>
            </span>
        </div>

        <div class="detail-row">
            <span class="detail-label">Status</span>
            <span class="detail-value">
                @if($payment->status === 'success')
                    <span class="badge badge--green"><span class="dot dot--green"></span>Success</span>
                @elseif($payment->status === 'pending')
                    <span class="badge badge--yellow"><span class="dot dot--yellow"></span>Pending</span>
                @else
                    <span class="badge badge--red"><span class="dot dot--red"></span>Failed</span>
                @endif
            </span>
        </div>

        <div class="detail-row">
            <span class="detail-label">Created At</span>
            <span class="detail-value">{{ $payment->created_at->format('d M Y, H:i:s') }}</span>
        </div>

        <div class="detail-row">
            <span class="detail-label">Paid At</span>
            <span class="detail-value">
                @if($payment->paid_at)
                    {{ $payment->paid_at->format('d M Y, H:i:s') }}
                @else
                    <span class="text-muted">Not paid yet</span>
                @endif
            </span>
        </div>
    </div>

    <!-- Order Information -->
    <div class="dash-card">
        <h3 class="dash-card__title" style="margin-bottom: 20px;">Order Information</h3>
        
        <div class="detail-row">
            <span class="detail-label">Order Number</span>
            <span class="detail-value" style="font-weight:700;">{{ $payment->order->order_number }}</span>
        </div>

        <div class="detail-row">
            <span class="detail-label">Order Status</span>
            <span class="detail-value">
                @php
                    $statusColors = [
                        'pending' => 'var(--color-pastel-yellow)',
                        'paid' => 'var(--color-pastel-blue)',
                        'completed' => 'var(--color-pastel-green)',
                        'cancelled' => '#FFB5B5'
                    ];
                    $statusColor = $statusColors[$payment->order->status] ?? '#eee';
                @endphp
                <span class="badge" style="background:{{ $statusColor }};">
                    {{ ucfirst($payment->order->status) }}
                </span>
            </span>
        </div>

        <div class="detail-row">
            <span class="detail-label">Order Total</span>
            <span class="detail-value">Rp {{ number_format($payment->order->total_amount, 0, ',', '.') }}</span>
        </div>

        <div class="detail-row">
            <span class="detail-label">Order Date</span>
            <span class="detail-value">{{ $payment->order->created_at->format('d M Y, H:i:s') }}</span>
        </div>
    </div>
</div>

<!-- Customer Information -->
<div class="dash-card" style="margin-top: 24px;">
    <h3 class="dash-card__title" style="margin-bottom: 20px;">Customer Information</h3>
    
    <div class="customer-info">
        <div class="customer-avatar">
            {{ strtoupper(substr($payment->order->user->name, 0, 1)) }}
        </div>
        <div>
            <div style="font-weight:700;font-size:1.1rem;margin-bottom:4px;">{{ $payment->order->user->name }}</div>
            <div style="color:#666;font-size:.9rem;margin-bottom:2px;">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="vertical-align:middle;margin-right:4px;">
                    <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/>
                </svg>
                {{ $payment->order->user->email }}
            </div>
            <div style="color:#666;font-size:.85rem;">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="vertical-align:middle;margin-right:4px;">
                    <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/>
                </svg>
                Customer since {{ $payment->order->user->created_at->format('M Y') }}
            </div>
        </div>
    </div>
</div>

<!-- Order Items -->
<div class="dash-card" style="margin-top: 24px;">
    <h3 class="dash-card__title" style="margin-bottom: 20px;">Order Items</h3>
    
    @if($payment->order->items->count() > 0)
        <div class="dash-table-wrap">
            <table class="dash-table">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Variant</th>
                        <th>Quantity</th>
                        <th>Price</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($payment->order->items as $item)
                    <tr>
                        <td>
                            <div style="display:flex;align-items:center;gap:10px;">
                                <span style="font-size:1.5rem;">{{ $item->variant->product->emoji }}</span>
                                <div style="font-weight:600;">{{ $item->variant->product->name }}</div>
                            </div>
                        </td>
                        <td>
                            <span class="badge" style="background:var(--color-pastel-purple);">
                                {{ $item->variant->name }}
                            </span>
                        </td>
                        <td>{{ $item->quantity }}</td>
                        <td>Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                        <td style="font-weight:700;color:var(--color-coral);">
                            Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                        </td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="4" style="text-align:right;font-weight:700;padding-top:16px;border-top:2px solid var(--border-color);">
                            Total:
                        </td>
                        <td style="font-weight:700;font-size:1.1rem;color:var(--color-coral);padding-top:16px;border-top:2px solid var(--border-color);">
                            Rp {{ number_format($payment->order->total_amount, 0, ',', '.') }}
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>
    @else
        <div style="text-align:center;padding:30px;color:#888;">
            <p>No items in this order</p>
        </div>
    @endif
</div>

<!-- Delivery Information (if exists) -->
@if($payment->order->delivery)
<div class="dash-card" style="margin-top: 24px;">
    <h3 class="dash-card__title" style="margin-bottom: 20px;">Delivery Information</h3>
    
    <div class="detail-row">
        <span class="detail-label">Delivery Status</span>
        <span class="detail-value">
            <span class="badge badge--green"><span class="dot dot--green"></span>Delivered</span>
        </span>
    </div>

    <div class="detail-row">
        <span class="detail-label">Delivered At</span>
        <span class="detail-value">{{ $payment->order->delivery->delivered_at->format('d M Y, H:i:s') }}</span>
    </div>
</div>
@endif

@push('styles')
<style>
/* Back button */
.back-btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 8px 16px;
    background: var(--color-white);
    border: 2px solid var(--border-color);
    border-radius: 8px;
    font-weight: 600;
    font-size: 0.9rem;
    text-decoration: none;
    color: var(--color-black);
    box-shadow: 2px 2px 0 var(--color-black);
    transition: all 0.2s;
}

.back-btn:hover {
    transform: translate(1px, 1px);
    box-shadow: 1px 1px 0 var(--color-black);
}

/* Detail grid */
.detail-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 24px;
}

/* Detail rows */
.detail-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 12px 0;
    border-bottom: 1px solid #eee;
}

.detail-row:last-child {
    border-bottom: none;
}

.detail-label {
    font-weight: 600;
    font-size: 0.9rem;
    color: #666;
}

.detail-value {
    font-size: 0.95rem;
    text-align: right;
}

/* Detail button */
.detail-btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 10px 18px;
    background: var(--color-pastel-blue);
    border: 2px solid var(--border-color);
    border-radius: 8px;
    font-weight: 600;
    font-size: 0.9rem;
    text-decoration: none;
    color: var(--color-black);
    box-shadow: 3px 3px 0 var(--color-black);
    transition: all 0.2s;
}

.detail-btn:hover {
    transform: translate(1px, 1px);
    box-shadow: 2px 2px 0 var(--color-black);
}

/* Customer info */
.customer-info {
    display: flex;
    align-items: center;
    gap: 16px;
}

.customer-avatar {
    width: 60px;
    height: 60px;
    background: var(--color-coral);
    border-radius: 50%;
    border: 3px solid var(--border-color);
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-weight: 700;
    font-size: 1.5rem;
    flex-shrink: 0;
}

/* Badge yellow variant */
.badge--yellow {
    background: var(--color-pastel-yellow);
}

.dot--yellow {
    background: #ffa500;
}

/* Responsive */
@media (max-width: 768px) {
    .detail-grid {
        grid-template-columns: 1fr;
    }

    .detail-row {
        flex-direction: column;
        align-items: flex-start;
        gap: 4px;
    }

    .detail-value {
        text-align: left;
    }
}
</style>
@endpush

@endsection
