@extends('layouts.app')

@section('title', 'Checkout - Konfirmasi Pesanan')

@section('content')

<div style="min-height: 100vh; background: var(--color-cream); padding: 100px 0 60px;">
    <div class="container" style="max-width: 1400px;">
        
        <!-- Badge -->
        <div style="text-align: center; margin-bottom: 24px;">
            <div style="display: inline-block; background: var(--color-pastel-yellow); padding: 8px 24px; border: 3px solid var(--color-black); border-radius: 50px; font-weight: 700; font-size: 0.85rem; text-transform: uppercase; letter-spacing: 1.5px; box-shadow: 3px 3px 0px var(--color-black);">
                📋 FORM CHECKOUT / PEMESANAN
            </div>
        </div>

        <!-- Page Title -->
        <h1 style="font-family: var(--font-heading); font-size: clamp(2.5rem, 5vw, 3.5rem); font-weight: 700; text-align: center; margin-bottom: 16px; line-height: 1.1;">
            Konfirmasi <span style="color: var(--color-coral);">Pesanan Anda</span>
        </h1>
        <p style="text-align: center; color: #666; font-size: 1.05rem; max-width: 700px; margin: 0 auto 48px; line-height: 1.6;">
            Periksa kembali detail pesanan Anda sebelum melanjutkan ke pembayaran.
        </p>
        
        <!-- Step Indicator -->
        <div class="step-container">
            <div class="step-item step-item--completed">
                <div class="step-badge">✓</div>
                <div class="step-content">
                    <div class="step-title">Pilih Produk</div>
                    <div class="step-subtitle">Produk digital pilihan</div>
                </div>
            </div>
            <div class="step-item step-item--active">
                <div class="step-badge">2</div>
                <div class="step-content">
                    <div class="step-title">Checkout</div>
                    <div class="step-subtitle">Review pesanan</div>
                </div>
            </div>
            <div class="step-item">
                <div class="step-badge">3</div>
                <div class="step-content">
                    <div class="step-title">Pembayaran</div>
                    <div class="step-subtitle">Upload bukti bayar</div>
                </div>
            </div>
            <div class="step-item">
                <div class="step-badge">4</div>
                <div class="step-content">
                    <div class="step-title">Delivery</div>
                    <div class="step-subtitle">Produk dikirim otomatis</div>
                </div>
            </div>
        </div>

        <!-- Back Button -->
        <div style="margin-bottom: 24px;">
            <a href="{{ route('order.create') }}" class="btn-back">
                ← Kembali ke Pilih Produk
            </a>
        </div>

        <!-- Main Content: Two Columns -->
        <form action="{{ route('order.store') }}" method="POST" id="checkoutForm">
            @csrf
            
            <div class="checkout-grid">
                
                <!-- Left Column: Order Summary -->
                <div class="checkout-main">
                    
                    <!-- Order Items -->
                    <div class="checkout-card">
                        <div class="checkout-card__header">
                            <h2>Ringkasan Pesanan</h2>
                            <button type="button" class="btn-stock">{{ $orderData['items'][0]['quantity'] }} ITEM</button>
                        </div>
                        <p class="checkout-card__subtitle">Produk yang akan Anda beli</p>
                        
                        @foreach($orderData['items'] as $index => $item)
                        <div class="order-item">
                            <div class="order-item__icon">
                                {{ $item['emoji'] ?? '📦' }}
                            </div>
                            <div class="order-item__details">
                                <h3 class="order-item__name">{{ $item['product_name'] }}</h3>
                                <div class="order-item__variant">{{ $item['variant_name'] }}</div>
                                <div class="order-item__meta">
                                    <span class="tag tag--blue">DIGITAL</span>
                                    <span class="tag tag--yellow">AUTO DELIVERY</span>
                                </div>
                            </div>
                            <div class="order-item__pricing">
                                <div class="order-item__quantity">{{ $item['quantity'] }}x</div>
                                <div class="order-item__price">Rp {{ number_format($item['price'], 0, ',', '.') }}</div>
                                <div class="order-item__subtotal">Rp {{ number_format($item['subtotal'], 0, ',', '.') }}</div>
                            </div>
                        </div>

                        <!-- Hidden inputs for order data -->
                        <input type="hidden" name="items[{{ $index }}][product_id]" value="{{ $item['product_id'] }}">
                        <input type="hidden" name="items[{{ $index }}][variant_id]" value="{{ $item['variant_id'] }}">
                        <input type="hidden" name="items[{{ $index }}][product_name]" value="{{ $item['product_name'] }}">
                        <input type="hidden" name="items[{{ $index }}][variant_name]" value="{{ $item['variant_name'] }}">
                        <input type="hidden" name="items[{{ $index }}][quantity]" value="{{ $item['quantity'] }}">
                        <input type="hidden" name="items[{{ $index }}][price]" value="{{ $item['price'] }}">
                        <input type="hidden" name="items[{{ $index }}][subtotal]" value="{{ $item['subtotal'] }}">
                        @endforeach
                    </div>

                    <!-- Payment Method -->
                    <div class="checkout-card">
                        <h2 class="checkout-card__title">Metode Pembayaran</h2>
                        <p class="checkout-card__subtitle">Pilih metode pembayaran yang tersedia</p>
                        
                        <div class="payment-methods">
                            <label class="payment-method payment-method--active">
                                <input type="radio" name="payment_method" value="qris_dummy" checked>
                                <div class="payment-method__content">
                                    <div class="payment-method__icon">
                                        <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <rect x="3" y="3" width="7" height="7"/>
                                            <rect x="14" y="3" width="7" height="7"/>
                                            <rect x="3" y="14" width="7" height="7"/>
                                            <rect x="14" y="14" width="7" height="7"/>
                                        </svg>
                                    </div>
                                    <div class="payment-method__details">
                                        <div class="payment-method__name">QRIS</div>
                                        <div class="payment-method__desc">Scan & Pay - Semua E-Wallet</div>
                                    </div>
                                    <div class="payment-method__check">✓</div>
                                </div>
                            </label>

                            <label class="payment-method" style="opacity: 0.5; cursor: not-allowed;">
                                <input type="radio" name="payment_method" value="bank_transfer" disabled>
                                <div class="payment-method__content">
                                    <div class="payment-method__icon">🏦</div>
                                    <div class="payment-method__details">
                                        <div class="payment-method__name">Transfer Bank</div>
                                        <div class="payment-method__desc">Segera Hadir</div>
                                    </div>
                                </div>
                            </label>
                        </div>
                    </div>

                    <!-- Total Amount -->
                    <div class="checkout-card" style="background: var(--color-pastel-yellow);">
                        <div style="display: flex; justify-content: space-between; align-items: center;">
                            <div>
                                <div style="font-size: 0.9rem; color: #666; margin-bottom: 4px;">Total Pembayaran</div>
                                <div style="font-family: var(--font-heading); font-size: 2rem; font-weight: 700; color: var(--color-coral);">
                                    Rp {{ number_format($orderData['total_amount'], 0, ',', '.') }}
                                </div>
                            </div>
                            <div style="font-size: 3rem;">💰</div>
                        </div>
                    </div>

                    <input type="hidden" name="total_amount" value="{{ $orderData['total_amount'] }}">

                    <!-- Submit Button -->
                    <button type="submit" class="btn-checkout" id="confirmBtn">
                        <span>Konfirmasi & Bayar</span>
                        <span style="font-size: 1.2rem;">→</span>
                    </button>

                </div>

                <!-- Right Column: Invoice Preview -->
                <div class="checkout-sidebar">
                    <div class="invoice-card">
                        <div class="invoice-header">
                            <h3>Invoice Preview</h3>
                            <div class="invoice-badge">PREVIEW</div>
                        </div>

                        <div class="invoice-body">
                            <div class="invoice-row">
                                <span class="invoice-label">Order Date</span>
                                <span class="invoice-value">{{ now()->format('d M Y, H:i') }}</span>
                            </div>
                            <div class="invoice-row">
                                <span class="invoice-label">Customer</span>
                                <span class="invoice-value">{{ auth()->user()->name ?? 'Guest' }}</span>
                            </div>
                            @if(auth()->user())
                            <div class="invoice-row">
                                <span class="invoice-label">Email</span>
                                <span class="invoice-value">{{ auth()->user()->email }}</span>
                            </div>
                            @endif
                            
                            <div class="invoice-divider"></div>
                            
                            <div style="margin: 16px 0;">
                                <div style="font-weight: 600; margin-bottom: 12px; font-size: 0.9rem;">Order Items:</div>
                                @foreach($orderData['items'] as $item)
                                <div style="display: flex; justify-content: space-between; padding: 8px 0; font-size: 0.9rem;">
                                    <div>
                                        <div style="font-weight: 600;">{{ $item['product_name'] }}</div>
                                        <div style="color: #666; font-size: 0.85rem;">{{ $item['variant_name'] }} × {{ $item['quantity'] }}</div>
                                    </div>
                                    <div style="font-weight: 600;">Rp {{ number_format($item['subtotal'], 0, ',', '.') }}</div>
                                </div>
                                @endforeach
                            </div>
                            
                            <div class="invoice-divider"></div>
                            
                            <div class="invoice-row">
                                <span class="invoice-label">Subtotal</span>
                                <span class="invoice-value">Rp {{ number_format($orderData['total_amount'], 0, ',', '.') }}</span>
                            </div>
                            <div class="invoice-row">
                                <span class="invoice-label">Admin Fee</span>
                                <span class="invoice-value" style="color: var(--color-pastel-green);">Rp 0</span>
                            </div>
                            
                            <div class="invoice-divider"></div>
                            
                            <div class="invoice-total">
                                <span>Total</span>
                                <span>Rp {{ number_format($orderData['total_amount'], 0, ',', '.') }}</span>
                            </div>

                            <div class="invoice-note">
                                <div style="font-size: 0.85rem; color: #666; line-height: 1.6;">
                                    ℹ️ Invoice resmi akan dikirim ke email Anda setelah pembayaran dikonfirmasi.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </form>

    </div>
</div>

@endsection

@push('styles')
<style>
/* Step Container - Same as create.blade.php */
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

/* Back Button */
.btn-back {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 12px 24px;
    background: var(--color-white);
    border: 3px solid var(--color-black);
    border-radius: 10px;
    font-family: var(--font-heading);
    font-weight: 600;
    font-size: 1rem;
    color: var(--color-black);
    text-decoration: none;
    transition: all 0.2s;
    box-shadow: 3px 3px 0px var(--color-black);
}

.btn-back:hover {
    background: var(--color-cream);
    transform: translate(-2px, -2px);
    box-shadow: 5px 5px 0px var(--color-black);
}

/* Checkout Grid */
.checkout-grid {
    display: grid;
    grid-template-columns: 1fr 400px;
    gap: 32px;
    align-items: start;
}

@media (max-width: 1024px) {
    .checkout-grid {
        grid-template-columns: 1fr;
    }
    
    .checkout-sidebar {
        order: -1;
    }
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

.checkout-card__header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 12px;
}

.checkout-card__header h2 {
    font-family: var(--font-heading);
    font-size: 1.4rem;
    font-weight: 700;
    margin: 0;
}

.btn-stock {
    background: var(--color-pastel-green);
    color: black;
    border: 2px solid black;
    border-radius: 20px;
    padding: 6px 16px;
    font-weight: 700;
    font-size: 0.75rem;
    cursor: default;
}

.checkout-card__subtitle {
    color: #666;
    font-size: 0.95rem;
    margin-bottom: 24px;
}

.checkout-card__title {
    font-family: var(--font-heading);
    font-size: 1.4rem;
    font-weight: 700;
    margin-bottom: 12px;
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
    width: 80px;
    height: 80px;
    background: var(--color-pastel-purple);
    border: 3px solid black;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2.5rem;
    flex-shrink: 0;
}

.order-item__details {
    flex: 1;
}

.order-item__name {
    font-family: var(--font-heading);
    font-size: 1.2rem;
    font-weight: 700;
    margin-bottom: 6px;
}

.order-item__variant {
    color: #666;
    font-size: 0.95rem;
    margin-bottom: 10px;
}

.order-item__meta {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
}

.tag {
    display: inline-block;
    padding: 4px 12px;
    border: 2px solid black;
    border-radius: 20px;
    font-size: 0.7rem;
    font-weight: 700;
}

.tag--blue { background: var(--color-pastel-blue); }
.tag--yellow { background: var(--color-pastel-yellow); }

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
    font-size: 1.3rem;
    font-weight: 700;
    color: var(--color-coral);
}

/* Payment Methods */
.payment-methods {
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.payment-method {
    display: block;
    cursor: pointer;
    position: relative;
}

.payment-method input[type="radio"] {
    position: absolute;
    opacity: 0;
}

.payment-method__content {
    display: flex;
    align-items: center;
    gap: 16px;
    padding: 20px;
    background: white;
    border: 3px solid black;
    border-radius: 10px;
    transition: all 0.2s;
}

.payment-method:hover .payment-method__content {
    background: var(--color-cream);
}

.payment-method--active .payment-method__content {
    background: var(--color-pastel-green);
    box-shadow: 3px 3px 0px black;
}

.payment-method__icon {
    width: 50px;
    height: 50px;
    background: var(--color-pastel-blue);
    border: 3px solid black;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
    flex-shrink: 0;
}

.payment-method__details {
    flex: 1;
}

.payment-method__name {
    font-family: var(--font-heading);
    font-weight: 700;
    font-size: 1.1rem;
    margin-bottom: 4px;
}

.payment-method__desc {
    font-size: 0.85rem;
    color: #666;
}

.payment-method__check {
    font-size: 1.5rem;
    color: var(--color-coral);
    font-weight: 700;
    display: none;
}

.payment-method--active .payment-method__check {
    display: block;
}

/* Invoice Card */
.invoice-card {
    background: white;
    border: 3px solid black;
    border-radius: 12px;
    box-shadow: 5px 5px 0px black;
    position: sticky;
    top: 100px;
}

.invoice-header {
    padding: 24px;
    border-bottom: 3px solid black;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.invoice-header h3 {
    font-family: var(--font-heading);
    font-size: 1.3rem;
    font-weight: 700;
    margin: 0;
}

.invoice-badge {
    background: var(--color-pastel-yellow);
    color: black;
    padding: 6px 14px;
    border: 2px solid black;
    border-radius: 20px;
    font-weight: 700;
    font-size: 0.85rem;
}

.invoice-body {
    padding: 24px;
}

.invoice-row {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    padding: 12px 0;
    gap: 16px;
}

.invoice-label {
    font-size: 0.9rem;
    color: #666;
    flex-shrink: 0;
}

.invoice-value {
    font-weight: 600;
    text-align: right;
    word-break: break-word;
}

.invoice-divider {
    height: 2px;
    background: black;
    margin: 16px 0;
}

.invoice-total {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 16px 0;
    font-family: var(--font-heading);
    font-size: 1.2rem;
    font-weight: 700;
}

.invoice-total span:last-child {
    font-size: 1.5rem;
    color: var(--color-coral);
}

.invoice-note {
    margin-top: 16px;
    padding: 16px;
    background: var(--color-pastel-yellow);
    border: 2px solid black;
    border-radius: 8px;
}

/* Checkout Button */
.btn-checkout {
    width: 100%;
    padding: 18px;
    background: var(--color-coral);
    color: white;
    border: 3px solid black;
    border-radius: 10px;
    font-family: var(--font-heading);
    font-weight: 700;
    font-size: 1.2rem;
    cursor: pointer;
    transition: all 0.2s;
    box-shadow: 5px 5px 0px black;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.btn-checkout:hover {
    transform: translate(2px, 2px);
    box-shadow: 3px 3px 0px black;
}

.btn-checkout:active {
    transform: translate(5px, 5px);
    box-shadow: 0px 0px 0px black;
}

@media (max-width: 768px) {
    .order-item {
        flex-direction: column;
        text-align: center;
    }

    .order-item__pricing {
        text-align: center;
    }
}
</style>
@endpush

@push('scripts')
<script>
document.getElementById('checkoutForm').addEventListener('submit', function(e) {
    const btn = document.getElementById('confirmBtn');
    btn.disabled = true;
    btn.innerHTML = '<span>Processing...</span><span>⏳</span>';
});
</script>
@endpush
