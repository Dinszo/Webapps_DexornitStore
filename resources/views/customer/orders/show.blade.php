@extends('customer.layouts.customer')

@section('page-title', 'Detail Pesanan #' . $order->order_number)
@section('title', 'Detail Pesanan #' . $order->order_number . ' - Dexornit Store')

@section('content')

@if(session('error'))
    <div class="dash-alert dash-alert--error">❌ {{ session('error') }}</div>
@endif

@if(session('success'))
    <div class="dash-alert dash-alert--success">✅ {{ session('success') }}</div>
@endif

@if(session('info'))
    <div class="dash-alert dash-alert--info">ℹ️ {{ session('info') }}</div>
@endif

@php
    $statusMap = [
        'pending' => [
            'label' => 'Menunggu Pembayaran',
            'class' => 'badge--orange',
            'description' => 'Pesanan sudah dibuat. Lanjutkan pembayaran agar produk digital bisa dikirim otomatis.',
        ],
        'paid' => [
            'label' => 'Pembayaran Berhasil',
            'class' => 'badge--blue',
            'description' => 'Pembayaran sudah berhasil. Sistem sedang memproses pengiriman produk digital.',
        ],
        'completed' => [
            'label' => 'Selesai',
            'class' => 'badge--green',
            'description' => 'Produk digital sudah dikirim dan bisa dilihat pada bagian Produk Digital.',
        ],
        'cancelled' => [
            'label' => 'Dibatalkan',
            'class' => 'badge--red',
            'description' => 'Pesanan ini dibatalkan dan tidak bisa diproses.',
        ],
    ];

    $status = $statusMap[$order->status] ?? [
        'label' => ucfirst($order->status),
        'class' => 'badge--gray',
        'description' => 'Status pesanan tidak dikenali.',
    ];

    $deliveryContent = $deliveryContent ?? [];
@endphp

<div class="page-actions">
    <a href="{{ route('customer.orders.index') }}" class="admin-header__btn admin-header__btn--secondary">
        ← Kembali ke Riwayat Pesanan
    </a>

    @if($order->status === 'pending')
        <a href="{{ route('customer.payment.show', $order) }}" class="admin-header__btn">
            Bayar Sekarang →
        </a>
    @endif
</div>

<div class="order-grid">
    <div class="dash-card">
        <div class="card-head">
            <div>
                <p class="muted">Nomor Pesanan</p>
                <h2>{{ $order->order_number }}</h2>
            </div>

            <span class="badge {{ $status['class'] }}">
                {{ $status['label'] }}
            </span>
        </div>

        <p class="status-desc">{{ $status['description'] }}</p>

        <div class="meta-grid">
            <div class="meta-box">
                <span>Tanggal Pesanan</span>
                <strong>{{ $order->created_at->format('d M Y, H:i') }}</strong>
            </div>

            <div class="meta-box">
                <span>Total Item</span>
                <strong>{{ $order->items->sum('quantity') }} item</strong>
            </div>

            <div class="meta-box">
                <span>Total Pembayaran</span>
                <strong>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</strong>
            </div>
        </div>
    </div>

    <div class="dash-card">
        <h2 class="section-title">🛒 Item Pesanan</h2>

        <div class="item-list">
            @foreach($order->items as $item)
                <div class="item-card">
                    <div>
                        <h3>{{ $item->product_name ?? $item->variant?->product?->name ?? 'Produk Digital' }}</h3>
                        <p>{{ $item->variant_name ?? $item->variant?->variant_name ?? 'Varian' }}</p>
                    </div>

                    <div class="item-price">
                        <strong>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</strong>
                        <span>{{ $item->quantity }} × Rp {{ number_format($item->price, 0, ',', '.') }}</span>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <div class="dash-card">
        <h2 class="section-title">💳 Informasi Pembayaran</h2>

        @if($order->payment)
            <div class="info-list">
                <div class="info-row">
                    <span>Metode</span>
                    <strong>{{ strtoupper(str_replace('_', ' ', $order->payment->payment_method)) }}</strong>
                </div>

                <div class="info-row">
                    <span>Status</span>

                    @if($order->payment->status === 'success')
                        <strong class="text-success">Berhasil</strong>
                    @elseif($order->payment->status === 'pending')
                        <strong class="text-warning">Menunggu Pembayaran</strong>
                    @else
                        <strong class="text-danger">{{ ucfirst($order->payment->status) }}</strong>
                    @endif
                </div>

                <div class="info-row">
                    <span>Nominal</span>
                    <strong>Rp {{ number_format($order->payment->amount, 0, ',', '.') }}</strong>
                </div>

                @if($order->payment->paid_at)
                    <div class="info-row">
                        <span>Dibayar Pada</span>
                        <strong>{{ $order->payment->paid_at->format('d M Y, H:i') }}</strong>
                    </div>
                @endif
            </div>
        @else
            <p class="empty-text">Data pembayaran belum dibuat.</p>
        @endif
    </div>

    <div class="dash-card delivery-card">
        <h2 class="section-title">🎁 Produk Digital</h2>

        @if($order->status === 'completed')
            @if($order->delivery)
                <div class="delivery-meta">
                    <span>Dikirim pada:</span>
                    <strong>{{ $order->delivery->delivered_at?->format('d M Y, H:i') ?? '-' }}</strong>
                </div>
            @endif

            @if(count($deliveryContent) > 0)
                <div class="delivery-list">
                    @foreach($deliveryContent as $deliveryItem)
                        <div class="delivery-item">
                            <div class="delivery-item__head">
                                <div>
                                    <h3>{{ $deliveryItem['product_name'] ?? 'Produk Digital' }}</h3>
                                    <p>{{ $deliveryItem['variant_name'] ?? 'Varian' }} · Qty {{ $deliveryItem['quantity'] ?? 1 }}</p>
                                </div>
                            </div>

                            @php
                                $stocks = $deliveryItem['digital_stocks'] ?? [];
                            @endphp

                            @if(count($stocks) > 0)
                                <div class="credential-list">
                                    @foreach($stocks as $index => $stock)
                                        <div class="credential-box">
                                            <div class="credential-title">
                                                Data Produk #{{ $index + 1 }}
                                            </div>

                                            @if(($stock['account_type'] ?? null) === 'credentials')
                                                @if(!empty($stock['email']))
                                                    <div class="credential-row">
                                                        <span>Email</span>
                                                        <code>{{ $stock['email'] }}</code>
                                                    </div>
                                                @endif

                                                @if(!empty($stock['username']))
                                                    <div class="credential-row">
                                                        <span>Username</span>
                                                        <code>{{ $stock['username'] }}</code>
                                                    </div>
                                                @endif

                                                @if(!empty($stock['password']))
                                                    <div class="credential-row">
                                                        <span>Password</span>
                                                        <code>{{ $stock['password'] }}</code>
                                                    </div>
                                                @endif

                                                @if(empty($stock['email']) && empty($stock['username']) && empty($stock['password']))
                                                    <p class="empty-text">
                                                        Data akun kosong. Cek stok digital di admin, karena sistem tidak bisa menampilkan data yang memang tidak ada. Kejam, tapi adil.
                                                    </p>
                                                @endif
                                            @elseif(($stock['account_type'] ?? null) === 'license')
                                                <div class="credential-row">
                                                    <span>License Code</span>
                                                    <code>{{ $stock['license_code'] ?? '-' }}</code>
                                                </div>
                                            @else
                                                @if(!empty($stock['email']))
                                                    <div class="credential-row">
                                                        <span>Email</span>
                                                        <code>{{ $stock['email'] }}</code>
                                                    </div>
                                                @endif

                                                @if(!empty($stock['username']))
                                                    <div class="credential-row">
                                                        <span>Username</span>
                                                        <code>{{ $stock['username'] }}</code>
                                                    </div>
                                                @endif

                                                @if(!empty($stock['password']))
                                                    <div class="credential-row">
                                                        <span>Password</span>
                                                        <code>{{ $stock['password'] }}</code>
                                                    </div>
                                                @endif

                                                @if(!empty($stock['license_code']))
                                                    <div class="credential-row">
                                                        <span>License Code</span>
                                                        <code>{{ $stock['license_code'] }}</code>
                                                    </div>
                                                @endif

                                                @if(empty($stock['email']) && empty($stock['username']) && empty($stock['password']) && empty($stock['license_code']))
                                                    <p class="empty-text">
                                                        Format produk digital tidak dikenali atau data akun kosong.
                                                    </p>
                                                @endif
                                            @endif

                                            @if(!empty($stock['notes']))
                                                <div class="credential-note">
                                                    <strong>Catatan:</strong> {{ $stock['notes'] }}
                                                </div>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="empty-delivery">
                                    <strong>Data akun belum tersedia untuk item ini.</strong>
                                    <p>
                                        Pesanan selesai, tapi akun/lisensi untuk item ini tidak ditemukan di delivery content atau relasi stok.
                                    </p>
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            @else
                <div class="empty-delivery">
                    <strong>Produk digital belum bisa ditampilkan.</strong>
                    <p>
                        Pesanan sudah selesai, tetapi data delivery kosong. Ini biasanya terjadi karena proses delivery tidak menyimpan akun/lisensi dengan benar.
                    </p>
                </div>
            @endif
        @elseif($order->status === 'pending')
            <div class="empty-delivery">
                <strong>Produk belum dikirim.</strong>
                <p>Selesaikan pembayaran dulu. Sistem baru mengirim produk digital setelah pembayaran berhasil.</p>
                <a href="{{ route('customer.payment.show', $order) }}" class="admin-header__btn">Bayar Sekarang</a>
            </div>
        @elseif($order->status === 'paid')
            <div class="empty-delivery">
                <strong>Pembayaran berhasil.</strong>
                <p>Produk digital sedang diproses. Jika delivery otomatis berjalan normal, status akan berubah menjadi selesai.</p>
            </div>
        @else
            <div class="empty-delivery">
                <strong>Tidak ada produk digital yang bisa ditampilkan.</strong>
                <p>Pesanan belum selesai atau sudah dibatalkan.</p>
            </div>
        @endif
    </div>
</div>

@endsection

@push('styles')
<style>
    .dash-alert {
        padding: 16px 20px;
        border: 3px solid black;
        border-radius: 10px;
        margin-bottom: 20px;
        font-weight: 600;
        box-shadow: 3px 3px 0 black;
    }

    .dash-alert--error {
        background: #FFB5B5;
        color: #9f1d1d;
    }

    .dash-alert--success {
        background: var(--color-pastel-green);
        color: #047857;
    }

    .dash-alert--info {
        background: var(--color-pastel-blue);
        color: #1d4ed8;
    }

    .page-actions {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
        margin-bottom: 24px;
    }

    .order-grid {
        display: grid;
        gap: 24px;
    }

    .dash-card {
        background: white;
        border: 3px solid black;
        border-radius: 12px;
        padding: 28px;
        box-shadow: 3px 3px 0 black;
    }

    .card-head {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 16px;
        flex-wrap: wrap;
    }

    .card-head h2 {
        font-family: var(--font-heading);
        font-size: 1.5rem;
        font-weight: 700;
        margin: 4px 0 0;
    }

    .muted {
        margin: 0;
        color: #666;
        font-size: .9rem;
    }

    .status-desc {
        margin: 16px 0 0;
        color: #555;
        line-height: 1.6;
    }

    .section-title {
        font-family: var(--font-heading);
        font-size: 1.3rem;
        font-weight: 700;
        margin-bottom: 20px;
    }

    .badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 7px 14px;
        border: 2px solid black;
        border-radius: 999px;
        font-size: .78rem;
        font-weight: 800;
        text-transform: uppercase;
    }

    .badge--green {
        background: var(--color-pastel-green);
    }

    .badge--blue {
        background: var(--color-pastel-blue);
    }

    .badge--orange {
        background: var(--color-pastel-yellow);
    }

    .badge--red {
        background: #FFB5B5;
    }

    .badge--gray {
        background: #eee;
    }

    .meta-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 14px;
        margin-top: 22px;
    }

    .meta-box {
        background: var(--color-cream);
        border: 2px solid black;
        border-radius: 10px;
        padding: 14px;
    }

    .meta-box span {
        display: block;
        color: #666;
        font-size: .82rem;
        margin-bottom: 6px;
    }

    .meta-box strong {
        font-size: 1rem;
    }

    .item-list {
        display: grid;
        gap: 12px;
    }

    .item-card {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 16px;
        background: var(--color-light-gray);
        border: 2px solid black;
        border-radius: 10px;
        padding: 16px;
    }

    .item-card h3 {
        font-size: 1rem;
        font-weight: 800;
        margin: 0 0 4px;
    }

    .item-card p {
        margin: 0;
        color: #666;
        font-size: .88rem;
    }

    .item-price {
        text-align: right;
    }

    .item-price strong {
        display: block;
        color: var(--color-coral);
        font-size: 1.05rem;
    }

    .item-price span {
        display: block;
        color: #666;
        font-size: .82rem;
        margin-top: 4px;
    }

    .info-list {
        display: grid;
        gap: 10px;
    }

    .info-row {
        display: flex;
        justify-content: space-between;
        gap: 16px;
        padding: 12px 0;
        border-bottom: 1px solid #ddd;
    }

    .info-row:last-child {
        border-bottom: 0;
    }

    .info-row span {
        color: #666;
    }

    .text-success {
        color: #047857;
    }

    .text-warning {
        color: #b45309;
    }

    .text-danger {
        color: #b91c1c;
    }

    .delivery-card {
        border-color: #047857;
    }

    .delivery-meta {
        display: flex;
        justify-content: space-between;
        gap: 12px;
        padding: 14px;
        border: 2px solid #047857;
        border-radius: 10px;
        background: #ecfdf5;
        margin-bottom: 18px;
    }

    .delivery-list {
        display: grid;
        gap: 16px;
    }

    .delivery-item {
        background: #ecfdf5;
        border: 2px solid #047857;
        border-radius: 10px;
        padding: 16px;
    }

    .delivery-item__head h3 {
        margin: 0 0 4px;
        font-size: 1.05rem;
        font-weight: 800;
    }

    .delivery-item__head p {
        margin: 0 0 14px;
        color: #047857;
        font-size: .88rem;
    }

    .credential-list {
        display: grid;
        gap: 12px;
    }

    .credential-box {
        background: white;
        border: 2px solid #047857;
        border-radius: 10px;
        padding: 14px;
        margin-top: 12px;
    }

    .credential-title {
        font-weight: 800;
        color: #047857;
        margin-bottom: 10px;
    }

    .credential-row {
        display: grid;
        grid-template-columns: 130px 1fr;
        gap: 12px;
        align-items: start;
        padding: 8px 0;
        border-bottom: 1px dashed #b7e4c7;
    }

    .credential-row:last-child {
        border-bottom: 0;
    }

    .credential-row span {
        color: #555;
        font-weight: 700;
    }

    .credential-row code {
        background: #f6fff8;
        padding: 6px 8px;
        border-radius: 6px;
        border: 1px solid #b7e4c7;
        word-break: break-all;
        display: block;
    }

    .credential-note {
        margin-top: 10px;
        background: #f6fff8;
        border-left: 4px solid #047857;
        padding: 10px;
        color: #444;
    }

    .empty-text {
        color: #666;
        margin: 0;
        line-height: 1.6;
    }

    .empty-delivery {
        background: var(--color-cream);
        border: 2px dashed black;
        border-radius: 10px;
        padding: 20px;
        margin-top: 12px;
    }

    .empty-delivery p {
        color: #666;
        margin: 8px 0 16px;
        line-height: 1.6;
    }

    @media (max-width: 768px) {
        .meta-grid {
            grid-template-columns: 1fr;
        }

        .item-card,
        .info-row,
        .delivery-meta {
            flex-direction: column;
        }

        .item-price {
            text-align: left;
        }

        .credential-row {
            grid-template-columns: 1fr;
            gap: 4px;
        }
    }
</style>
@endpush