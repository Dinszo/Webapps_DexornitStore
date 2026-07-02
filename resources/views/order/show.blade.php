@extends('layouts.app')

@section('title', 'Order Detail - ' . $order->order_number)

@section('content')

<div style="min-height: 100vh; background: var(--color-cream); padding: 100px 0 60px;">
    <div class="container" style="max-width: 1200px;">
        
        <!-- Step Indicator -->
        <div class="step-container">
            <div class="step-item step-item--completed">
                <div class="step-badge">✓</div>
                <div class="step-content">
                    <div class="step-title">Pilih Produk</div>
                    <div class="step-subtitle">Produk digital pilihan</div>
                </div>
            </div>
            <div class="step-item step-item--completed">
                <div class="step-badge">✓</div>
                <div class="step-content">
                    <div class="step-title">Checkout</div>
                    <div class="step-subtitle">Review pesanan</div>
                </div>
            </div>
            <div class="step-item step-item--completed">
                <div class="step-badge">✓</div>
                <div class="step-content">
                    <div class="step-title">Pembayaran</div>
                    <div class="step-subtitle">Upload bukti bayar</div>
                </div>
            </div>
            <div class="step-item step-item--active">
                <div class="step-badge">✓</div>
                <div class="step-content">
                    <div class="step-title">Delivery</div>
                    <div class="step-subtitle">Produk dikirim otomatis</div>
                </div>
            </div>
        </div>

        <!-- Success Message -->
        @if(session('success') || $order->status === 'delivered')
        <div class="success-message">
            <div class="success-message__icon">🎉</div>
            <div class="success-message__content">
                <h2>Pembayaran Berhasil!</h2>
                <p>Terima kasih telah berbelanja di Dexornit Store. Produk digital Anda sudah siap digunakan!</p>
            </div>
        </div>
        @endif

        <!-- Page Title -->
        <div style="text-align: center; margin: 48px 0 32px;">
            <div style="display: inline-block; background: var(--color-pastel-green); padding: 6px 20px; border: 3px solid black; border-radius: 50px; font-weight: 700; font-size: 0.85rem; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 16px;">
                ORDER COMPLETE
            </div>
            <h1 style="font-family: var(--font-heading); font-size: clamp(2rem, 5vw, 2.5rem); font-weight: 700; margin-bottom: 12px;">
                Detail <span style="color: var(--color-coral);">Pesanan</span>
            </h1>
            <p style="color: #666; font-size: 1.05rem; max-width: 700px; margin: 0 auto;">
                Pesanan Anda telah selesai. Lihat detail dan produk digital yang sudah dikirim di bawah ini.
            </p>
        </div>

        <!-- Main Content -->
        <div style="max-width: 900px; margin: 0 auto;">
            
            <!-- Order Metadata Card -->
            <div class="checkout-card" style="background: white;">
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 24px;">
                    <div>
                        <div class="meta-label">Order Number</div>
                        <div class="meta-value" style="font-family: monospace; color: var(--color-coral);">{{ $order->order_number }}</div>
                    </div>
                    <div>
                        <div class="meta-label">Order Date</div>
                        <div class="meta-value">{{ $order->created_at->format('d M Y, H:i') }}</div>
                    </div>
                    <div>
                        <div class="meta-label">Status</div>
                        <div class="meta-value">
                            <span class="status-badge status-badge--{{ $order->status }}">{{ strtoupper($order->status) }}</span>
                        </div>
                    </div>
                </div>

                <div class="invoice-divider" style="margin: 24px 0;"></div>

                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 24px;">
                    <div>
                        <div class="meta-label">Customer</div>
                        <div class="meta-value">{{ $order->customer_name ?? auth()->user()->name }}</div>
                    </div>
                    <div>
                        <div class="meta-label">Payment Method</div>
                        <div class="meta-value">{{ strtoupper($order->payment->payment_method ?? 'QRIS') }}</div>
                    </div>
                    <div>
                        <div class="meta-label">Total Amount</div>
                        <div class="meta-value" style="font-size: 1.3rem; color: var(--color-coral); font-weight: 700;">
                            Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                        </div>
                    </div>
                </div>
            </div>

            <!-- Delivered Items Section -->
            @if($order->delivery && $order->delivery->deliveryItems && $order->delivery->deliveryItems->count() > 0)
            <div class="checkout-card" style="background: var(--color-pastel-green);">
                <div class="section-header">
                    <h2 style="font-family: var(--font-heading); font-size: 1.6rem; font-weight: 700; margin: 0;">
                        🎁 Produk Digital Anda
                    </h2>
                    <p style="color: #666; font-size: 0.95rem; margin: 8px 0 0;">
                        Berikut adalah akses produk digital yang telah Anda beli
                    </p>
                </div>

                <div class="delivered-items">
                    @foreach($order->delivery->deliveryItems as $deliveryItem)
                    <div class="delivered-item">
                        <div class="delivered-item__header">
                            <div class="delivered-item__icon">
                                @php
                                    $orderItem = $order->items->firstWhere('id', $deliveryItem->order_item_id);
                                @endphp
                                {{ $orderItem->product_emoji ?? '📦' }}
                            </div>
                            <div class="delivered-item__info">
                                <h3 class="delivered-item__name">{{ $orderItem->product_name ?? 'Product' }}</h3>
                                <div class="delivered-item__variant">{{ $orderItem->variant_name ?? 'Standard' }}</div>
                            </div>
                            <span class="status-badge status-badge--delivered">✓ DELIVERED</span>
                        </div>

                        <div class="credentials-box">
                            @if($deliveryItem->digitalStock)
                                @if($deliveryItem->digitalStock->account_type === 'credentials')
                                    <!-- Account Credentials -->
                                    <div class="credential-item">
                                        <div class="credential-label">
                                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                                                <circle cx="12" cy="7" r="4"/>
                                            </svg>
                                            Username / Email
                                        </div>
                                        <div class="credential-value" id="username-{{ $deliveryItem->id }}">
                                            {{ $deliveryItem->digitalStock->username ?? $deliveryItem->digitalStock->email }}
                                        </div>
                                        <button type="button" class="btn-copy" onclick="copyToClipboard('username-{{ $deliveryItem->id }}', this)">
                                            📋 Copy
                                        </button>
                                    </div>

                                    <div class="credential-item">
                                        <div class="credential-label">
                                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                                                <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                                            </svg>
                                            Password
                                        </div>
                                        <div class="credential-value" id="password-{{ $deliveryItem->id }}">
                                            {{ $deliveryItem->digitalStock->password }}
                                        </div>
                                        <button type="button" class="btn-copy" onclick="copyToClipboard('password-{{ $deliveryItem->id }}', this)">
                                            📋 Copy
                                        </button>
                                    </div>
                                @else
                                    <!-- License Code -->
                                    <div class="credential-item">
                                        <div class="credential-label">
                                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                <path d="M21 2l-2 2m-7.61 7.61a5.5 5.5 0 1 1-7.778 7.778 5.5 5.5 0 0 1 7.777-7.777zm0 0L15.5 7.5m0 0l3 3L22 7l-3-3m-3.5 3.5L19 4"/>
                                            </svg>
                                            License Code
                                        </div>
                                        <div class="credential-value" id="license-{{ $deliveryItem->id }}" style="font-family: monospace; letter-spacing: 1px;">
                                            {{ $deliveryItem->digitalStock->license_code }}
                                        </div>
                                        <button type="button" class="btn-copy" onclick="copyToClipboard('license-{{ $deliveryItem->id }}', this)">
                                            📋 Copy
                                        </button>
                                    </div>
                                @endif

                                @if($deliveryItem->digitalStock->notes)
                                <div style="margin-top: 12px; padding: 12px; background: white; border: 2px solid black; border-radius: 6px; font-size: 0.85rem; color: #666;">
                                    ℹ️ <strong>Catatan:</strong> {{ $deliveryItem->digitalStock->notes }}
                                </div>
                                @endif
                            @else
                                <div style="text-align: center; padding: 20px; color: #666;">
                                    <div style="font-size: 2rem; margin-bottom: 8px;">⏳</div>
                                    <div style="font-weight: 600;">Processing...</div>
                                    <div style="font-size: 0.85rem; margin-top: 4px;">Produk sedang disiapkan</div>
                                </div>
                            @endif
                        </div>
                    </div>
                    @endforeach
                </div>

                <div class="security-notice">
                    🔒 <strong>Penting:</strong> Simpan credentials ini dengan aman. Jangan bagikan kepada siapapun untuk keamanan akun Anda.
                </div>
            </div>
            @else
            <div class="checkout-card" style="background: var(--color-pastel-yellow);">
                <div style="text-align: center; padding: 20px;">
                    <div style="font-size: 3rem; margin-bottom: 12px;">⏳</div>
                    <h3 style="font-family: var(--font-heading); font-weight: 700; margin-bottom: 8px;">Sedang Memproses</h3>
                    <p style="color: #666; margin: 0;">Produk digital Anda sedang disiapkan dan akan segera dikirim.</p>
                </div>
            </div>
            @endif

            <!-- Order Items List -->
            <div class="checkout-card">
                <h2 style="font-family: var(--font-heading); font-size: 1.4rem; font-weight: 700; margin-bottom: 20px;">
                    📦 Items Purchased
                </h2>

                @foreach($order->items as $item)
                <div class="order-item">
                    <div class="order-item__icon">{{ $item->product_emoji ?? '📦' }}</div>
                    <div class="order-item__details">
                        <h3 class="order-item__name">{{ $item->product_name }}</h3>
                        <div class="order-item__variant">{{ $item->variant_name }}</div>
                    </div>
                    <div class="order-item__pricing">
                        <div class="order-item__quantity">{{ $item->quantity }}x</div>
                        <div class="order-item__price">Rp {{ number_format($item->price, 0, ',', '.') }}</div>
                        <div class="order-item__subtotal">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</div>
                    </div>
                </div>
                @endforeach

                <div class="invoice-divider"></div>

                <div style="display: flex; justify-content: space-between; align-items: center; padding: 16px 0;">
                    <span style="font-family: var(--font-heading); font-size: 1.2rem; font-weight: 700;">Total</span>
                    <span style="font-family: var(--font-heading); font-size: 1.8rem; font-weight: 700; color: var(--color-coral);">
                        Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                    </span>
                </div>
            </div>

            <!-- Action Buttons -->
            <div style="display: flex; gap: 16px; flex-wrap: wrap;">
                <a href="{{ route('home') }}" class="btn-secondary">
                    ← Kembali ke Beranda
                </a>
                @auth
                <a href="{{ route('customer.dashboard') }}" class="btn-secondary" style="background: var(--color-pastel-blue);">
                    📊 Lihat Riwayat Pesanan
                </a>
                @endauth
            </div>

        </div>

    </div>
</div>

@endsection

@push('styles')
<style>
/* Step Container */
.step-container {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 16px;
    margin-bottom: 48px;
}

@media (max-width: 1024px) {
    .step-container {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 640px) {
    .step-container {
        grid-template-columns: 1fr;
    }
}

.step-item {
    background: var(--color-white);
    border: 3px solid var(--color-black);
    border-radius: 12px;
    padding: 20px;
    display: flex;
    align-items: center;
    gap: 16px;
    transition: all 0.3s;
    opacity: 0.6;
}

.step-item--completed {
    background: var(--color-pastel-blue);
    box-shadow: 3px 3px 0px var(--color-black);
    opacity: 1;
}

.step-item--active {
    background: var(--color-pastel-green);
    box-shadow: 4px 4px 0px var(--color-black);
    opacity: 1;
}

.step-badge {
    width: 48px;
    height: 48px;
    border-radius: 50%;
    background: var(--color-white);
    border: 3px solid var(--color-black);
    display: flex;
    align-items: center;
    justify-content: center;
    font-family: var(--font-heading);
    font-weight: 700;
    font-size: 1.3rem;
    flex-shrink: 0;
}

.step-item--completed .step-badge {
    background: var(--color-pastel-blue);
    color: var(--color-black);
}

.step-item--active .step-badge {
    background: var(--color-coral);
    color: var(--color-white);
}

.step-content {
    flex: 1;
    min-width: 0;
}

.step-title {
    font-family: var(--font-heading);
    font-weight: 700;
    font-size: 1.05rem;
    margin-bottom: 4px;
}

.step-subtitle {
    font-size: 0.85rem;
    color: #666;
}

/* Success Message */
.success-message {
    display: flex;
    align-items: center;
    gap: 24px;
    padding: 32px;
    background: var(--color-pastel-green);
    border: 3px solid black;
    border-radius: 16px;
    box-shadow: 5px 5px 0px black;
    margin: 32px 0;
}

.success-message__icon {
    font-size: 4rem;
    flex-shrink: 0;
}

.success-message__content h2 {
    font-family: var(--font-heading);
    font-size: 1.8rem;
    font-weight: 700;
    margin: 0 0 8px;
}

.success-message__content p {
    margin: 0;
    color: #666;
    font-size: 1.05rem;
}

/* Checkout Cards */
.checkout-card {
    background: white;
    border: 3px solid black;
    border-radius: 12px;
    padding: 32px;
    box-shadow: 5px 5px 0px black;
    margin-bottom: 24px;
}

/* Meta Values */
.meta-label {
    font-size: 0.85rem;
    color: #666;
    margin-bottom: 6px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.meta-value {
    font-family: var(--font-heading);
    font-size: 1.1rem;
    font-weight: 700;
}

/* Status Badge */
.status-badge {
    display: inline-block;
    padding: 6px 14px;
    border: 2px solid black;
    border-radius: 20px;
    font-size: 0.75rem;
    font-weight: 700;
    text-transform: uppercase;
}

.status-badge--pending { background: var(--color-pastel-yellow); }
.status-badge--paid { background: var(--color-pastel-blue); }
.status-badge--delivered { background: var(--color-pastel-green); }
.status-badge--cancelled { background: #fee; color: #c33; border-color: #c33; }

/* Delivered Items */
.section-header {
    margin-bottom: 24px;
}

.delivered-items {
    display: flex;
    flex-direction: column;
    gap: 20px;
    margin-bottom: 24px;
}

.delivered-item {
    background: white;
    border: 3px solid black;
    border-radius: 12px;
    padding: 24px;
    box-shadow: 3px 3px 0px black;
}

.delivered-item__header {
    display: flex;
    align-items: center;
    gap: 16px;
    margin-bottom: 20px;
}

.delivered-item__icon {
    width: 60px;
    height: 60px;
    background: var(--color-pastel-purple);
    border: 3px solid black;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2rem;
    flex-shrink: 0;
}

.delivered-item__info {
    flex: 1;
}

.delivered-item__name {
    font-family: var(--font-heading);
    font-size: 1.2rem;
    font-weight: 700;
    margin: 0 0 4px;
}

.delivered-item__variant {
    font-size: 0.9rem;
    color: #666;
}

/* Credentials Box */
.credentials-box {
    background: var(--color-cream);
    border: 2px solid black;
    border-radius: 10px;
    padding: 20px;
}

.credential-item {
    display: grid;
    grid-template-columns: 140px 1fr auto;
    gap: 12px;
    align-items: center;
    padding: 14px;
    background: white;
    border: 2px solid black;
    border-radius: 8px;
    margin-bottom: 12px;
}

.credential-item:last-child {
    margin-bottom: 0;
}

.credential-label {
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: 0.85rem;
    font-weight: 600;
    color: #666;
}

.credential-value {
    font-family: var(--font-heading);
    font-weight: 600;
    font-size: 1rem;
    word-break: break-all;
    padding: 8px 12px;
    background: var(--color-cream);
    border: 2px solid black;
    border-radius: 6px;
}

.btn-copy {
    padding: 8px 16px;
    background: var(--color-pastel-blue);
    color: black;
    border: 2px solid black;
    border-radius: 6px;
    font-weight: 700;
    font-size: 0.85rem;
    cursor: pointer;
    transition: all 0.2s;
    white-space: nowrap;
}

.btn-copy:hover {
    background: var(--color-pastel-green);
    transform: translateY(-2px);
    box-shadow: 2px 2px 0px black;
}

.btn-copy:active {
    transform: translateY(0);
    box-shadow: none;
}

.btn-copy.copied {
    background: var(--color-pastel-green);
}

/* Security Notice */
.security-notice {
    padding: 16px;
    background: white;
    border: 2px solid black;
    border-radius: 8px;
    font-size: 0.9rem;
    line-height: 1.6;
}

/* Order Item */
.order-item {
    display: flex;
    gap: 20px;
    align-items: flex-start;
    padding: 20px;
    background: var(--color-cream);
    border: 3px solid black;
    border-radius: 10px;
    margin-bottom: 16px;
}

.order-item__icon {
    width: 60px;
    height: 60px;
    background: var(--color-pastel-purple);
    border: 3px solid black;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2rem;
    flex-shrink: 0;
}

.order-item__details {
    flex: 1;
}

.order-item__name {
    font-family: var(--font-heading);
    font-size: 1.1rem;
    font-weight: 700;
    margin-bottom: 6px;
}

.order-item__variant {
    color: #666;
    font-size: 0.9rem;
}

.order-item__pricing {
    text-align: right;
}

.order-item__quantity {
    font-size: 0.9rem;
    color: #666;
    margin-bottom: 4px;
}

.order-item__price {
    font-size: 0.95rem;
    color: #666;
    margin-bottom: 4px;
}

.order-item__subtotal {
    font-family: var(--font-heading);
    font-size: 1.2rem;
    font-weight: 700;
    color: var(--color-coral);
}

/* Invoice Divider */
.invoice-divider {
    height: 2px;
    background: black;
    margin: 20px 0;
}

/* Buttons */
.btn-secondary {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 14px 24px;
    background: white;
    color: black;
    border: 3px solid black;
    border-radius: 10px;
    font-family: var(--font-heading);
    font-weight: 600;
    font-size: 1rem;
    text-decoration: none;
    cursor: pointer;
    transition: all 0.2s;
    box-shadow: 3px 3px 0px black;
}

.btn-secondary:hover {
    transform: translate(2px, 2px);
    box-shadow: 1px 1px 0px black;
}

.btn-secondary:active {
    transform: translate(3px, 3px);
    box-shadow: 0px 0px 0px black;
}

/* Responsive */
@media (max-width: 768px) {
    .order-item {
        flex-direction: column;
        text-align: center;
    }

    .order-item__pricing {
        text-align: center;
    }

    .credential-item {
        grid-template-columns: 1fr;
        gap: 10px;
    }

    .credential-label {
        justify-content: center;
    }

    .delivered-item__header {
        flex-direction: column;
        text-align: center;
    }

    .success-message {
        flex-direction: column;
        text-align: center;
    }
}
</style>
@endpush

@push('scripts')
<script>
function copyToClipboard(elementId, button) {
    const element = document.getElementById(elementId);
    const text = element.textContent.trim();
    
    navigator.clipboard.writeText(text).then(() => {
        const originalText = button.innerHTML;
        button.innerHTML = '✓ Copied!';
        button.classList.add('copied');
        
        setTimeout(() => {
            button.innerHTML = originalText;
            button.classList.remove('copied');
        }, 2000);
    }).catch(err => {
        console.error('Failed to copy:', err);
        alert('Failed to copy to clipboard');
    });
}
</script>
@endpush
