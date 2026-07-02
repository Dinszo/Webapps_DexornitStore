@extends('layouts.app')

@section('title', 'Pembayaran Pesanan - Dexornit Store')

@section('content')

<div class="payment-page">
    <div class="container payment-container">

        <div class="order-badge">
            💳 PEMBAYARAN PESANAN
        </div>

        <h1 class="payment-title">
            Scan QRIS <span>Dummy</span>
        </h1>

        <p class="payment-subtitle">
            Ini simulasi pembayaran. Klik tombol “Sudah Bayar” untuk memproses transaksi dan auto-delivery produk digital.
        </p>

        @if(session('error'))
            <div class="payment-alert payment-alert--error">
                ❌ {{ session('error') }}
            </div>
        @endif

        @if(session('success'))
            <div class="payment-alert payment-alert--success">
                ✅ {{ session('success') }}
            </div>
        @endif

        @if(session('info'))
            <div class="payment-alert payment-alert--info">
                ℹ️ {{ session('info') }}
            </div>
        @endif

        <div class="step-container">
            <div class="step-item step-item--completed">
                <div class="step-badge">✓</div>
                <div>
                    <div class="step-title">Pilih Produk</div>
                    <div class="step-subtitle">Selesai</div>
                </div>
            </div>

            <div class="step-item step-item--completed">
                <div class="step-badge">✓</div>
                <div>
                    <div class="step-title">Checkout</div>
                    <div class="step-subtitle">Selesai</div>
                </div>
            </div>

            <div class="step-item step-item--active">
                <div class="step-badge">3</div>
                <div>
                    <div class="step-title">Pembayaran</div>
                    <div class="step-subtitle">QRIS dummy</div>
                </div>
            </div>

            <div class="step-item">
                <div class="step-badge">4</div>
                <div>
                    <div class="step-title">Selesai</div>
                    <div class="step-subtitle">Produk dikirim</div>
                </div>
            </div>
        </div>

        <div class="order-number-badge">
            <span>Nomor Pesanan</span>
            <strong>{{ $order->order_number }}</strong>
        </div>

        <div class="payment-grid">
            <div class="payment-card">
                <h2 class="payment-card__title">📱 Scan QRIS</h2>

                <div class="qr-container">
                    <div class="qr-code">
                        <svg width="250" height="250" viewBox="0 0 250 250">
                            <rect width="250" height="250" fill="white"/>
                            <rect x="15" y="15" width="60" height="60" fill="black"/>
                            <rect x="27" y="27" width="36" height="36" fill="white"/>
                            <rect x="175" y="15" width="60" height="60" fill="black"/>
                            <rect x="187" y="27" width="36" height="36" fill="white"/>
                            <rect x="15" y="175" width="60" height="60" fill="black"/>
                            <rect x="27" y="187" width="36" height="36" fill="white"/>
                            <rect x="100" y="100" width="50" height="50" fill="black"/>
                            <rect x="112" y="112" width="26" height="26" fill="white"/>
                            <rect x="90" y="30" width="20" height="20" fill="black"/>
                            <rect x="130" y="45" width="16" height="16" fill="black"/>
                            <rect x="90" y="180" width="18" height="18" fill="black"/>
                            <rect x="160" y="170" width="26" height="26" fill="black"/>
                            <rect x="190" y="100" width="18" height="18" fill="black"/>
                            <text x="125" y="244" text-anchor="middle" font-size="13" font-weight="bold">QRIS - DUMMY</text>
                        </svg>
                    </div>

                    <div class="qr-warning">
                        ⚠️ QRIS ini hanya simulasi untuk kebutuhan testing aplikasi.
                    </div>
                </div>

                <div class="amount-card">
                    <span>Total Pembayaran</span>
                    <strong>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</strong>
                </div>

                <form action="{{ route('customer.payment.confirm', $order) }}" method="POST" id="paymentForm">
                    @csrf

                    <button type="submit" class="btn-pay" id="confirmBtn">
                        <span>✅ Sudah Bayar</span>
                        <span>→</span>
                    </button>
                </form>

                <p class="pay-note">
                    Dengan klik tombol di atas, sistem akan menganggap pembayaran berhasil dan memproses pengiriman produk digital.
                </p>
            </div>

            <aside class="invoice-card">
                <div class="invoice-header">
                    <h3>Detail Pesanan</h3>
                    <span class="invoice-badge">{{ strtoupper($order->status) }}</span>
                </div>

                <div class="invoice-body">
                    <div class="invoice-row invoice-row--meta">
                        <span>Nomor</span>
                        <strong>{{ $order->order_number }}</strong>
                    </div>

                    <div class="invoice-row invoice-row--meta">
                        <span>Tanggal</span>
                        <strong>{{ $order->created_at->format('d M Y, H:i') }}</strong>
                    </div>

                    <div class="invoice-divider"></div>

                    @foreach($order->items as $item)
                        <div class="invoice-row">
                            <div>
                                <div class="invoice-name">
                                    {{ $item->product_name ?? $item->variant?->product?->name ?? 'Produk Digital' }}
                                </div>
                                <div class="invoice-meta">
                                    {{ $item->variant_name ?? $item->variant?->variant_name ?? 'Varian' }} × {{ $item->quantity }}
                                </div>
                            </div>

                            <strong>
                                Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                            </strong>
                        </div>
                    @endforeach

                    <div class="invoice-divider"></div>

                    <div class="invoice-total">
                        <span>Total</span>
                        <strong>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</strong>
                    </div>

                    <div class="invoice-note">
                        ⚡ Produk digital akan tampil di detail pesanan setelah pembayaran diproses.
                    </div>
                </div>
            </aside>
        </div>

        <div class="payment-actions">
            <a href="{{ route('customer.orders.index') }}" class="btn-back">
                ← Riwayat Pesanan
            </a>
        </div>
    </div>
</div>

@endsection

@push('styles')
<style>
    .payment-page {
        min-height: 100vh;
        background: var(--color-cream);
        padding: 100px 0 70px;
    }

    .payment-container {
        max-width: 1300px;
    }

    .order-badge {
        width: fit-content;
        margin: 0 auto 24px;
        background: var(--color-pastel-yellow);
        padding: 8px 24px;
        border: 3px solid var(--color-black);
        border-radius: 999px;
        font-weight: 800;
        font-size: .85rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        box-shadow: 3px 3px 0 var(--color-black);
    }

    .payment-title {
        font-family: var(--font-heading);
        font-size: clamp(2.4rem, 5vw, 3.5rem);
        font-weight: 800;
        text-align: center;
        margin-bottom: 12px;
        line-height: 1.1;
    }

    .payment-title span {
        color: var(--color-coral);
    }

    .payment-subtitle {
        text-align: center;
        color: #666;
        max-width: 760px;
        margin: 0 auto 34px;
        font-size: 1rem;
    }

    .payment-alert {
        max-width: 900px;
        margin: 0 auto 24px;
        padding: 16px 20px;
        border: 3px solid black;
        border-radius: 12px;
        box-shadow: 3px 3px 0 black;
        font-weight: 600;
    }

    .payment-alert--error {
        background: #FFB5B5;
        color: #9f1d1d;
    }

    .payment-alert--success {
        background: var(--color-pastel-green);
        color: #047857;
    }

    .payment-alert--info {
        background: var(--color-pastel-blue);
        color: #1d4ed8;
    }

    .step-container {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 16px;
        margin-bottom: 28px;
    }

    .step-item {
        background: white;
        border: 3px solid black;
        border-radius: 12px;
        padding: 18px;
        display: flex;
        align-items: center;
        gap: 14px;
        opacity: .55;
    }

    .step-item--completed {
        background: var(--color-pastel-blue);
        opacity: 1;
        box-shadow: 3px 3px 0 black;
    }

    .step-item--active {
        background: var(--color-pastel-green);
        opacity: 1;
        box-shadow: 4px 4px 0 black;
    }

    .step-badge {
        width: 44px;
        height: 44px;
        border: 3px solid black;
        border-radius: 50%;
        display: grid;
        place-items: center;
        background: white;
        font-family: var(--font-heading);
        font-weight: 800;
        font-size: 1.2rem;
        flex-shrink: 0;
    }

    .step-title {
        font-family: var(--font-heading);
        font-weight: 800;
    }

    .step-subtitle {
        color: #666;
        font-size: .83rem;
        margin-top: 2px;
    }

    .order-number-badge {
        margin: 0 auto 28px;
        width: fit-content;
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 14px 22px;
        background: white;
        border: 3px solid black;
        border-radius: 12px;
        box-shadow: 3px 3px 0 black;
    }

    .order-number-badge span {
        color: #666;
        font-size: .9rem;
    }

    .order-number-badge strong {
        font-family: var(--font-heading);
        font-size: 1.1rem;
    }

    .payment-grid {
        display: grid;
        grid-template-columns: 1fr 390px;
        gap: 28px;
        align-items: start;
    }

    .payment-card,
    .invoice-card {
        background: white;
        border: 3px solid black;
        border-radius: 14px;
        box-shadow: 5px 5px 0 black;
    }

    .payment-card {
        padding: 28px;
    }

    .payment-card__title {
        font-family: var(--font-heading);
        text-align: center;
        font-weight: 800;
        font-size: 1.4rem;
        margin-bottom: 22px;
    }

    .qr-container {
        background: var(--color-cream);
        border: 3px dashed black;
        border-radius: 12px;
        padding: 28px;
        text-align: center;
        margin-bottom: 22px;
    }

    .qr-code {
        display: inline-block;
        background: white;
        border: 3px solid black;
        border-radius: 12px;
        padding: 18px;
        box-shadow: 3px 3px 0 black;
    }

    .qr-code svg {
        display: block;
        width: 240px;
        height: 240px;
    }

    .qr-warning {
        margin-top: 18px;
        background: var(--color-pastel-yellow);
        border: 2px solid black;
        border-radius: 10px;
        padding: 12px;
        font-weight: 600;
    }

    .amount-card {
        background: var(--color-pastel-yellow);
        border: 3px solid black;
        border-radius: 12px;
        padding: 18px;
        margin-bottom: 20px;
        text-align: center;
    }

    .amount-card span {
        display: block;
        color: #666;
        font-size: .9rem;
        margin-bottom: 8px;
    }

    .amount-card strong {
        display: block;
        font-family: var(--font-heading);
        color: var(--color-coral);
        font-size: 2rem;
    }

    .btn-pay {
        width: 100%;
        padding: 16px;
        background: var(--color-coral);
        color: white;
        border: 3px solid black;
        border-radius: 10px;
        box-shadow: 4px 4px 0 black;
        font-family: var(--font-heading);
        font-weight: 800;
        font-size: 1.1rem;
        cursor: pointer;
        display: flex;
        justify-content: space-between;
        align-items: center;
        transition: .2s;
    }

    .btn-pay:hover,
    .btn-back:hover {
        transform: translate(2px, 2px);
        box-shadow: 2px 2px 0 black;
    }

    .btn-pay:disabled {
        background: #ccc;
        color: #777;
        cursor: not-allowed;
    }

    .pay-note {
        color: #777;
        font-size: .82rem;
        text-align: center;
        margin: 14px 0 0;
        line-height: 1.5;
    }

    .invoice-card {
        position: sticky;
        top: 100px;
        overflow: hidden;
    }

    .invoice-header {
        padding: 22px;
        border-bottom: 3px solid black;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .invoice-header h3 {
        font-family: var(--font-heading);
        font-weight: 800;
        font-size: 1.3rem;
        margin: 0;
    }

    .invoice-badge {
        background: var(--color-pastel-yellow);
        border: 2px solid black;
        border-radius: 999px;
        padding: 5px 12px;
        font-weight: 800;
        font-size: .82rem;
    }

    .invoice-body {
        padding: 22px;
    }

    .invoice-row {
        display: flex;
        justify-content: space-between;
        gap: 12px;
        padding: 13px 0;
        border-bottom: 1px solid #eee;
    }

    .invoice-row--meta span {
        color: #666;
    }

    .invoice-name {
        font-weight: 800;
        margin-bottom: 4px;
    }

    .invoice-meta {
        color: #666;
        font-size: .84rem;
    }

    .invoice-row strong {
        color: var(--color-black);
        text-align: right;
    }

    .invoice-divider {
        height: 3px;
        background: black;
        margin: 16px 0;
    }

    .invoice-total {
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-family: var(--font-heading);
        font-size: 1.15rem;
        font-weight: 800;
        margin-bottom: 18px;
    }

    .invoice-total strong {
        color: var(--color-coral);
        font-size: 1.35rem;
    }

    .invoice-note {
        background: var(--color-pastel-green);
        border: 2px solid black;
        border-radius: 10px;
        padding: 14px;
        font-size: .86rem;
        line-height: 1.5;
    }

    .payment-actions {
        margin-top: 32px;
        text-align: center;
    }

    .btn-back {
        display: inline-flex;
        padding: 12px 22px;
        background: white;
        color: black;
        border: 3px solid black;
        border-radius: 10px;
        box-shadow: 4px 4px 0 black;
        text-decoration: none;
        font-family: var(--font-heading);
        font-weight: 800;
    }

    @media (max-width: 1024px) {
        .step-container {
            grid-template-columns: repeat(2, 1fr);
        }

        .payment-grid {
            grid-template-columns: 1fr;
        }

        .invoice-card {
            position: static;
        }
    }

    @media (max-width: 720px) {
        .step-container {
            grid-template-columns: 1fr;
        }

        .order-number-badge {
            flex-direction: column;
            text-align: center;
        }

        .qr-code svg {
            width: 200px;
            height: 200px;
        }
    }
</style>
@endpush

@push('scripts')
<script>
    const paymentForm = document.getElementById('paymentForm');
    const confirmBtn = document.getElementById('confirmBtn');

    paymentForm.addEventListener('submit', function () {
        confirmBtn.disabled = true;
        confirmBtn.innerHTML = '<span>⏳ Memproses...</span>';
    });
</script>
@endpush