@extends('layouts.app')

@section('title', 'Checkout Pesanan - Dexornit Store')

@section('content')

<div class="checkout-page">
    <div class="container checkout-container">

        <div class="order-badge">
            🧾 REVIEW PESANAN
        </div>

        <h1 class="checkout-title">
            Konfirmasi <span>Checkout</span>
        </h1>

        <p class="checkout-subtitle">
            Periksa kembali produk, varian, jumlah, dan total pembayaran sebelum membuat pesanan.
        </p>

        @if(session('error'))
            <div class="checkout-alert checkout-alert--error">
                ❌ {{ session('error') }}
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

            <div class="step-item step-item--active">
                <div class="step-badge">2</div>
                <div>
                    <div class="step-title">Checkout</div>
                    <div class="step-subtitle">Review pesanan</div>
                </div>
            </div>

            <div class="step-item">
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

        <div class="checkout-grid">
            <div class="checkout-main">
                <div class="checkout-card">
                    <h2 class="checkout-card__title">🛒 Item Pesanan</h2>
                    <p class="checkout-card__subtitle">
                        Berikut daftar produk digital yang akan kamu beli.
                    </p>

                    <div class="item-list">
                        @foreach($orderData['items'] as $item)
                            <div class="checkout-item">
                                <div class="checkout-item__left">
                                    <div class="checkout-item__emoji">{{ $item['emoji'] ?? '🎁' }}</div>
                                    <div>
                                        <h3>{{ $item['product_name'] }}</h3>
                                        <p>{{ $item['variant_name'] }}</p>
                                        <span>Qty {{ $item['quantity'] }} × Rp {{ number_format($item['price'], 0, ',', '.') }}</span>
                                    </div>
                                </div>

                                <strong>
                                    Rp {{ number_format($item['subtotal'], 0, ',', '.') }}
                                </strong>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="checkout-card">
                    <h2 class="checkout-card__title">⚡ Catatan Pengiriman</h2>
                    <p class="checkout-card__subtitle">
                        Setelah pembayaran dikonfirmasi, sistem akan mengambil stok digital yang sudah di-reserve dan mengirimkannya otomatis ke detail pesanan.
                    </p>

                    <div class="info-box">
                        Produk digital bisa berupa akun email-password, username-password, atau license code. Jadi jangan kaget kalau yang datang bukan paket kardus. Ini produk digital, bukan ekspedisi antar galon.
                    </div>
                </div>
            </div>

            <aside class="checkout-sidebar">
                <div class="invoice-card">
                    <div class="invoice-header">
                        <h3>Invoice</h3>
                        <span class="invoice-badge">Pending</span>
                    </div>

                    <div class="invoice-body">
                        @foreach($orderData['items'] as $item)
                            <div class="invoice-row">
                                <div>
                                    <div class="invoice-name">{{ $item['product_name'] }}</div>
                                    <div class="invoice-meta">{{ $item['variant_name'] }} × {{ $item['quantity'] }}</div>
                                </div>

                                <strong>
                                    Rp {{ number_format($item['subtotal'], 0, ',', '.') }}
                                </strong>
                            </div>
                        @endforeach

                        <div class="invoice-divider"></div>

                        <div class="invoice-total">
                            <span>Total</span>
                            <strong>Rp {{ number_format($orderData['total_amount'], 0, ',', '.') }}</strong>
                        </div>

                        <form method="POST" action="{{ route('customer.orders.store') }}" id="checkoutForm">
                            @csrf

                            @foreach($orderData['items'] as $index => $item)
                                <input type="hidden" name="items[{{ $index }}][variant_id]" value="{{ $item['variant_id'] }}">
                                <input type="hidden" name="items[{{ $index }}][quantity]" value="{{ $item['quantity'] }}">
                            @endforeach

                            <button type="submit" class="btn-checkout" id="confirmCheckoutBtn">
                                <span>Buat Pesanan</span>
                                <span>→</span>
                            </button>
                        </form>

                        <a href="{{ route('customer.orders.create') }}" class="btn-cancel">
                            ← Ubah Pesanan
                        </a>
                    </div>
                </div>
            </aside>
        </div>

    </div>
</div>

@endsection

@push('styles')
<style>
    .checkout-page {
        min-height: 100vh;
        background: var(--color-cream);
        padding: 100px 0 70px;
    }

    .checkout-container {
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

    .checkout-title {
        font-family: var(--font-heading);
        font-size: clamp(2.4rem, 5vw, 3.5rem);
        font-weight: 800;
        text-align: center;
        margin-bottom: 12px;
        line-height: 1.1;
    }

    .checkout-title span {
        color: var(--color-coral);
    }

    .checkout-subtitle {
        text-align: center;
        color: #666;
        max-width: 720px;
        margin: 0 auto 34px;
        font-size: 1rem;
    }

    .checkout-alert {
        max-width: 900px;
        margin: 0 auto 24px;
        padding: 16px 20px;
        border: 3px solid black;
        border-radius: 12px;
        box-shadow: 3px 3px 0 black;
        font-weight: 600;
    }

    .checkout-alert--error {
        background: #FFB5B5;
        color: #9f1d1d;
    }

    .step-container {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 16px;
        margin-bottom: 36px;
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

    .checkout-grid {
        display: grid;
        grid-template-columns: 1fr 390px;
        gap: 28px;
        align-items: start;
    }

    .checkout-card,
    .invoice-card {
        background: white;
        border: 3px solid black;
        border-radius: 14px;
        box-shadow: 5px 5px 0 black;
    }

    .checkout-card {
        padding: 28px;
        margin-bottom: 24px;
    }

    .checkout-card__title {
        font-family: var(--font-heading);
        font-size: 1.35rem;
        font-weight: 800;
        margin-bottom: 8px;
    }

    .checkout-card__subtitle {
        color: #666;
        margin-bottom: 20px;
    }

    .item-list {
        display: grid;
        gap: 14px;
    }

    .checkout-item {
        display: flex;
        justify-content: space-between;
        gap: 18px;
        align-items: center;
        background: var(--color-cream);
        border: 2px solid black;
        border-radius: 12px;
        padding: 16px;
    }

    .checkout-item__left {
        display: flex;
        gap: 14px;
        align-items: center;
    }

    .checkout-item__emoji {
        width: 52px;
        height: 52px;
        border: 2px solid black;
        border-radius: 12px;
        background: white;
        display: grid;
        place-items: center;
        font-size: 1.5rem;
        flex-shrink: 0;
    }

    .checkout-item h3 {
        margin: 0 0 4px;
        font-family: var(--font-heading);
        font-weight: 800;
    }

    .checkout-item p {
        margin: 0 0 4px;
        color: #666;
    }

    .checkout-item span {
        color: #777;
        font-size: .86rem;
    }

    .checkout-item strong {
        color: var(--color-coral);
        white-space: nowrap;
    }

    .info-box {
        background: var(--color-pastel-blue);
        border: 2px solid black;
        border-radius: 10px;
        padding: 16px;
        line-height: 1.6;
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

    .invoice-name {
        font-weight: 800;
        margin-bottom: 4px;
    }

    .invoice-meta {
        color: #666;
        font-size: .84rem;
    }

    .invoice-row strong {
        color: var(--color-coral);
        white-space: nowrap;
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
        margin-bottom: 22px;
    }

    .invoice-total strong {
        color: var(--color-coral);
        font-size: 1.35rem;
    }

    .btn-checkout,
    .btn-cancel {
        width: 100%;
        border: 3px solid black;
        border-radius: 10px;
        box-shadow: 4px 4px 0 black;
        font-family: var(--font-heading);
        font-weight: 800;
        text-decoration: none;
        transition: .2s;
    }

    .btn-checkout {
        padding: 16px;
        background: var(--color-coral);
        color: white;
        cursor: pointer;
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 1.05rem;
    }

    .btn-cancel {
        margin-top: 14px;
        padding: 14px;
        background: white;
        color: black;
        display: flex;
        justify-content: center;
    }

    .btn-checkout:hover,
    .btn-cancel:hover {
        transform: translate(2px, 2px);
        box-shadow: 2px 2px 0 black;
    }

    @media (max-width: 1024px) {
        .step-container {
            grid-template-columns: repeat(2, 1fr);
        }

        .checkout-grid {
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

        .checkout-item {
            align-items: flex-start;
            flex-direction: column;
        }
    }
</style>
@endpush

@push('scripts')
<script>
    document.getElementById('checkoutForm').addEventListener('submit', function () {
        const btn = document.getElementById('confirmCheckoutBtn');
        btn.disabled = true;
        btn.innerHTML = '<span>⏳ Membuat Pesanan...</span>';
    });
</script>
@endpush