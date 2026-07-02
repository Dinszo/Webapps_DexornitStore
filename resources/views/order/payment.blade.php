@extends('layouts.app')

@section('title', 'Pembayaran - ' . $order->order_number)

@section('content')

<div style="min-height: 100vh; background: var(--color-cream); padding: 100px 0 60px;">
    <div class="container" style="max-width: 1400px;">
        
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
            <div class="step-item step-item--active">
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

        <!-- Page Title -->
        <div style="text-align: center; margin: 48px 0 32px;">
            <div style="display: inline-block; background: var(--color-pastel-blue); padding: 6px 20px; border: 3px solid black; border-radius: 50px; font-weight: 700; font-size: 0.85rem; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 16px;">
                STEP 3: PAYMENT
            </div>
            <h1 style="font-family: var(--font-heading); font-size: clamp(2rem, 5vw, 2.5rem); font-weight: 700; margin-bottom: 12px;">
                Selesaikan <span style="color: var(--color-coral);">Pembayaran</span>
            </h1>
            <p style="color: #666; font-size: 1.05rem; max-width: 700px; margin: 0 auto;">
                Scan kode QRIS di bawah dengan aplikasi e-wallet Anda untuk menyelesaikan pembayaran.
            </p>
        </div>

        <!-- Main Content: Two Columns -->
        <div class="checkout-grid">
            
            <!-- Left Column: Payment -->
            <div class="checkout-main">
                
                <!-- Order Number Badge -->
                <div style="margin-bottom: 24px;">
                    <div class="order-number-badge">
                        <span style="color: #666;">Order Number:</span>
                        <span style="font-family: var(--font-heading); font-weight: 700; font-size: 1.3rem; color: var(--color-coral);">
                            {{ $order->order_number }}
                        </span>
                    </div>
                </div>

                <!-- QRIS Payment Card -->
                <div class="checkout-card">
                    <h2 class="checkout-card__title">💳 Scan QRIS untuk Membayar</h2>
                    <p class="checkout-card__subtitle">Gunakan aplikasi e-wallet favorit Anda (GoPay, OVO, Dana, ShopeePay, dll)</p>
                    
                    <!-- QR Code Container -->
                    <div class="qr-container">
                        <div class="qr-code">
                            <!-- Dummy QR Code SVG -->
                            <svg viewBox="0 0 200 200" xmlns="http://www.w3.org/2000/svg">
                                <!-- Border -->
                                <rect width="200" height="200" fill="white" stroke="black" stroke-width="2"/>
                                
                                <!-- Top-left corner -->
                                <rect x="10" y="10" width="60" height="60" fill="black"/>
                                <rect x="20" y="20" width="40" height="40" fill="white"/>
                                <rect x="30" y="30" width="20" height="20" fill="black"/>
                                
                                <!-- Top-right corner -->
                                <rect x="130" y="10" width="60" height="60" fill="black"/>
                                <rect x="140" y="20" width="40" height="40" fill="white"/>
                                <rect x="150" y="30" width="20" height="20" fill="black"/>
                                
                                <!-- Bottom-left corner -->
                                <rect x="10" y="130" width="60" height="60" fill="black"/>
                                <rect x="20" y="140" width="40" height="40" fill="white"/>
                                <rect x="30" y="150" width="20" height="20" fill="black"/>
                                
                                <!-- Random pattern blocks -->
                                <rect x="80" y="15" width="10" height="10" fill="black"/>
                                <rect x="95" y="15" width="10" height="10" fill="black"/>
                                <rect x="110" y="15" width="10" height="10" fill="black"/>
                                <rect x="80" y="30" width="10" height="10" fill="black"/>
                                <rect x="110" y="30" width="10" height="10" fill="black"/>
                                <rect x="80" y="45" width="10" height="10" fill="black"/>
                                <rect x="95" y="45" width="10" height="10" fill="black"/>
                                <rect x="110" y="45" width="10" height="10" fill="black"/>
                                
                                <rect x="15" y="80" width="10" height="10" fill="black"/>
                                <rect x="30" y="80" width="10" height="10" fill="black"/>
                                <rect x="45" y="80" width="10" height="10" fill="black"/>
                                <rect x="60" y="80" width="10" height="10" fill="black"/>
                                
                                <rect x="80" y="80" width="10" height="10" fill="black"/>
                                <rect x="95" y="80" width="10" height="10" fill="black"/>
                                <rect x="110" y="80" width="10" height="10" fill="black"/>
                                
                                <rect x="130" y="80" width="10" height="10" fill="black"/>
                                <rect x="145" y="80" width="10" height="10" fill="black"/>
                                <rect x="160" y="80" width="10" height="10" fill="black"/>
                                <rect x="175" y="80" width="10" height="10" fill="black"/>
                                
                                <rect x="80" y="95" width="10" height="10" fill="black"/>
                                <rect x="110" y="95" width="10" height="10" fill="black"/>
                                
                                <rect x="80" y="110" width="10" height="10" fill="black"/>
                                <rect x="95" y="110" width="10" height="10" fill="black"/>
                                <rect x="110" y="110" width="10" height="10" fill="black"/>
                                
                                <rect x="130" y="130" width="10" height="10" fill="black"/>
                                <rect x="145" y="130" width="10" height="10" fill="black"/>
                                <rect x="160" y="130" width="10" height="10" fill="black"/>
                                
                                <rect x="130" y="145" width="10" height="10" fill="black"/>
                                <rect x="160" y="145" width="10" height="10" fill="black"/>
                                
                                <rect x="130" y="160" width="10" height="10" fill="black"/>
                                <rect x="145" y="160" width="10" height="10" fill="black"/>
                                <rect x="160" y="160" width="10" height="10" fill="black"/>
                                <rect x="175" y="160" width="10" height="10" fill="black"/>
                            </svg>
                        </div>
                        
                        <!-- Demo Warning -->
                        <div class="qr-warning">
                            ⚠️ <strong>QRIS SIMULASI</strong> - Ini adalah kode QR demo untuk keperluan testing. Dalam produksi, ini akan diganti dengan QRIS payment gateway yang sesungguhnya.
                        </div>
                    </div>

                    <!-- Payment Instructions -->
                    <div class="payment-instructions">
                        <h3 style="font-family: var(--font-heading); font-weight: 700; margin-bottom: 12px;">
                            📱 Cara Pembayaran:
                        </h3>
                        <ol style="padding-left: 20px; color: #666; line-height: 1.8;">
                            <li>Buka aplikasi e-wallet Anda (GoPay, OVO, Dana, ShopeePay, dll)</li>
                            <li>Pilih menu <strong>Scan QR</strong> atau <strong>Bayar</strong></li>
                            <li>Arahkan kamera ke kode QR di atas</li>
                            <li>Periksa jumlah pembayaran dan konfirmasi</li>
                            <li>Klik tombol <strong>"Sudah Bayar"</strong> di bawah setelah pembayaran berhasil</li>
                        </ol>
                    </div>
                </div>

                <!-- Payment Amount Card -->
                <div class="checkout-card" style="background: var(--color-pastel-yellow);">
                    <div style="display: flex; justify-content: space-between; align-items: center;">
                        <div>
                            <div style="font-size: 0.9rem; color: #666; margin-bottom: 4px;">Total yang Harus Dibayar</div>
                            <div style="font-family: var(--font-heading); font-size: 2.5rem; font-weight: 700; color: var(--color-coral);">
                                Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                            </div>
                            <div style="font-size: 0.85rem; color: #666; margin-top: 8px;">
                                Via {{ strtoupper($order->payment->payment_method ?? 'QRIS') }}
                            </div>
                        </div>
                        <div style="font-size: 4rem;">💰</div>
                    </div>
                </div>

                <!-- Confirm Payment Button -->
                <form action="{{ route('order.payment.confirm', $order->order_number) }}" method="POST" id="confirmPaymentForm" style="display: grid; grid-template-columns: 1fr 200px; gap: 16px;">
                    @csrf
                    <button type="submit" class="btn-checkout" id="confirmPaymentBtn">
                        <span>✅ Sudah Bayar</span>
                        <span style="font-size: 1.2rem;">→</span>
                    </button>
                    <a href="{{ route('home') }}" class="btn-cancel-order">
                        <span>❌ Batal</span>
                    </a>
                </form>

                <!-- Help Notice -->
                <div style="text-align: center; margin-top: 20px; padding: 16px; background: white; border: 2px dashed #ccc; border-radius: 10px;">
                    <p style="margin: 0; color: #666; font-size: 0.9rem;">
                        💬 Mengalami kesulitan? <a href="{{ route('home') }}#contact" style="color: var(--color-coral); font-weight: 600;">Hubungi Customer Service</a>
                    </p>
                </div>

            </div>

            <!-- Right Column: Order Details -->
            <div class="checkout-sidebar">
                <div class="invoice-card">
                    <div class="invoice-header">
                        <h3>Detail Pesanan</h3>
                        <div class="invoice-badge">{{ strtoupper($order->status) }}</div>
                    </div>

                    <div class="invoice-body">
                        <div class="invoice-row">
                            <span class="invoice-label">Order Number</span>
                            <span class="invoice-value" style="font-family: monospace;">{{ $order->order_number }}</span>
                        </div>
                        <div class="invoice-row">
                            <span class="invoice-label">Order Date</span>
                            <span class="invoice-value">{{ $order->created_at->format('d M Y, H:i') }}</span>
                        </div>
                        <div class="invoice-row">
                            <span class="invoice-label">Status</span>
                            <span class="invoice-value">
                                <span class="status-badge status-badge--pending">{{ ucfirst($order->status) }}</span>
                            </span>
                        </div>
                        
                        <div class="invoice-divider"></div>
                        
                        <div style="margin: 16px 0;">
                            <div style="font-weight: 600; margin-bottom: 12px; font-size: 0.9rem;">Order Items:</div>
                            @foreach($order->items as $item)
                            <div style="padding: 12px 0; border-bottom: 1px solid #eee;">
                                <div style="display: flex; justify-content: space-between; margin-bottom: 4px;">
                                    <div style="font-weight: 600;">{{ $item->product_name }}</div>
                                    <div style="font-weight: 700; color: var(--color-coral);">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</div>
                                </div>
                                <div style="font-size: 0.85rem; color: #666;">
                                    {{ $item->variant_name }} × {{ $item->quantity }}
                                </div>
                            </div>
                            @endforeach
                        </div>
                        
                        <div class="invoice-divider"></div>
                        
                        <div class="invoice-total">
                            <span>Total</span>
                            <span>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
                        </div>

                        <div class="invoice-note">
                            <div style="font-size: 0.85rem; color: #666; line-height: 1.6;">
                                ⚡ Produk digital akan dikirim otomatis ke email Anda setelah pembayaran dikonfirmasi.
                            </div>
                        </div>
                    </div>
                </div>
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

/* Cancel Button */
.btn-cancel {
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

.btn-cancel:hover {
    background: #ffebee;
    transform: translate(-2px, -2px);
    box-shadow: 5px 5px 0px var(--color-black);
}

/* Order Number Badge */
.order-number-badge {
    display: inline-flex;
    align-items: center;
    gap: 12px;
    padding: 16px 24px;
    background: white;
    border: 3px solid black;
    border-radius: 12px;
    box-shadow: 3px 3px 0px black;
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

.checkout-card__title {
    font-family: var(--font-heading);
    font-size: 1.4rem;
    font-weight: 700;
    margin-bottom: 12px;
}

.checkout-card__subtitle {
    color: #666;
    font-size: 0.95rem;
    margin-bottom: 24px;
}

/* QR Code Container */
.qr-container {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 20px;
    padding: 32px;
    background: var(--color-cream);
    border: 3px dashed black;
    border-radius: 12px;
    margin-bottom: 24px;
}

.qr-code {
    width: 250px;
    height: 250px;
    padding: 16px;
    background: white;
    border: 3px solid black;
    border-radius: 12px;
    box-shadow: 3px 3px 0px black;
}

.qr-code svg {
    width: 100%;
    height: 100%;
    display: block;
}

.qr-warning {
    max-width: 500px;
    padding: 16px;
    background: var(--color-pastel-yellow);
    border: 2px solid black;
    border-radius: 8px;
    font-size: 0.9rem;
    line-height: 1.6;
    text-align: center;
}

/* Payment Instructions */
.payment-instructions {
    padding: 24px;
    background: var(--color-pastel-blue);
    border: 3px solid black;
    border-radius: 10px;
}

.payment-instructions ol {
    margin: 0;
}

.payment-instructions li {
    margin-bottom: 8px;
}

/* Status Badge */
.status-badge {
    display: inline-block;
    padding: 4px 12px;
    border: 2px solid black;
    border-radius: 20px;
    font-size: 0.75rem;
    font-weight: 700;
    text-transform: uppercase;
}

.status-badge--pending {
    background: var(--color-pastel-yellow);
}

.status-badge--paid {
    background: var(--color-pastel-green);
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
    background: var(--color-pastel-green);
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

.btn-checkout:disabled {
    background: #ccc;
    cursor: not-allowed;
    opacity: 0.6;
}

.btn-cancel-order {
    width: 100%;
    padding: 18px;
    background: var(--color-white);
    color: var(--color-black);
    border: 3px solid black;
    border-radius: 10px;
    font-family: var(--font-heading);
    font-weight: 700;
    font-size: 1.2rem;
    cursor: pointer;
    transition: all 0.2s;
    box-shadow: 5px 5px 0px black;
    display: flex;
    justify-content: center;
    align-items: center;
    text-decoration: none;
}

.btn-cancel-order:hover {
    background: #ffebee;
    transform: translate(2px, 2px);
    box-shadow: 3px 3px 0px black;
}

.btn-cancel-order:active {
    transform: translate(5px, 5px);
    box-shadow: 0px 0px 0px black;
}

@media (max-width: 768px) {
    #confirmPaymentForm {
        grid-template-columns: 1fr !important;
    }
}

@media (max-width: 768px) {
    .qr-code {
        width: 200px;
        height: 200px;
    }

    .order-number-badge {
        flex-direction: column;
        gap: 8px;
    }
}
</style>
@endpush

@push('scripts')
<script>
document.getElementById('confirmPaymentForm').addEventListener('submit', function(e) {
    const btn = document.getElementById('confirmPaymentBtn');
    btn.disabled = true;
    btn.innerHTML = '<span>⏳ Processing...</span>';
});
</script>
@endpush
