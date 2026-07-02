@extends('admin.layouts.admin')

@section('title', 'Payment Management')
@section('page-title', 'Payment Management')

@section('content')

@if(session('success'))
    <div class="dash-alert dash-alert--success">
        ✅ {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="dash-alert dash-alert--error">
        ❌ {{ session('error') }}
    </div>
@endif

<div class="dash-card payment-filter-card">
    <h3 class="dash-card__title payment-section-title">Filter Payments</h3>

    <form method="GET" action="{{ route('admin.payments.index') }}" class="filter-form">
        <div class="filter-grid">
            <div class="form-group">
                <label for="status" class="form-label">Status</label>
                <select name="status" id="status" class="form-input">
                    <option value="">All Status</option>
                    <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="success" {{ request('status') === 'success' ? 'selected' : '' }}>Success</option>
                    <option value="failed" {{ request('status') === 'failed' ? 'selected' : '' }}>Failed</option>
                </select>
            </div>

            <div class="form-group">
                <label for="start_date" class="form-label">Start Date</label>
                <input
                    type="date"
                    name="start_date"
                    id="start_date"
                    class="form-input"
                    value="{{ request('start_date') }}"
                >
            </div>

            <div class="form-group">
                <label for="end_date" class="form-label">End Date</label>
                <input
                    type="date"
                    name="end_date"
                    id="end_date"
                    class="form-input"
                    value="{{ request('end_date') }}"
                >
            </div>

            <div class="form-group filter-action-group">
                <button type="submit" class="filter-btn filter-btn--primary">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="11" cy="11" r="8"/>
                        <path d="m21 21-4.35-4.35"/>
                    </svg>
                    Filter
                </button>

                <a href="{{ route('admin.payments.index') }}" class="filter-btn filter-btn--secondary">
                    Reset
                </a>
            </div>
        </div>
    </form>
</div>

<div class="dash-card payment-table-card">
    <div class="dash-card__header payment-table-header">
        <div>
            <h3 class="dash-card__title payment-section-title">All Payments</h3>
            <p class="payment-subtitle">
                Data pembayaran customer berdasarkan transaksi pesanan.
            </p>
        </div>

        <a href="{{ route('admin.payments.export', request()->query()) }}" class="dash-btn dash-btn--blue payment-export-btn">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none"
                 stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                <polyline points="7 10 12 15 17 10"/>
                <line x1="12" y1="15" x2="12" y2="3"/>
            </svg>
            Export CSV
        </a>
    </div>

    @if($payments->count() > 0)
        <div class="dash-table-wrap payment-table-wrap">
            <table class="dash-table payment-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Order Number</th>
                        <th>Customer</th>
                        <th class="text-right">Amount</th>
                        <th>Method</th>
                        <th>Status</th>
                        <th>Paid At</th>
                        <th class="text-right">Action</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($payments as $payment)
                        @php
                            $order = $payment->order;
                            $customer = $order?->user;

                            $statusLabel = match($payment->status) {
                                'success' => 'Success',
                                'pending' => 'Pending',
                                'failed' => 'Failed',
                                default => ucfirst($payment->status ?? 'Unknown'),
                            };

                            $statusClass = match($payment->status) {
                                'success' => 'badge--green',
                                'pending' => 'badge--yellow',
                                'failed' => 'badge--red',
                                default => 'badge--gray',
                            };

                            $dotClass = match($payment->status) {
                                'success' => 'dot--green',
                                'pending' => 'dot--yellow',
                                'failed' => 'dot--red',
                                default => 'dot--gray',
                            };

                            $methodLabel = strtoupper(str_replace('_', ' ', $payment->payment_method ?? '-'));
                        @endphp

                        <tr>
                            <td>
                                <span class="payment-id">#{{ $payment->id }}</span>
                            </td>

                            <td>
                                <div class="payment-order-number">
                                    {{ $order?->order_number ?? 'Order tidak ditemukan' }}
                                </div>
                                <div class="payment-date">
                                    {{ $payment->created_at?->format('d M Y, H:i') ?? '-' }}
                                </div>
                            </td>

                            <td>
                                <div class="payment-customer-name">
                                    {{ $customer?->name ?? 'Customer tidak ditemukan' }}
                                </div>
                                <div class="payment-customer-email">
                                    {{ $customer?->email ?? '-' }}
                                </div>
                            </td>

                            <td class="text-right">
                                <span class="payment-amount">
                                    Rp {{ number_format((float) $payment->amount, 0, ',', '.') }}
                                </span>
                            </td>

                            <td>
                                <span class="payment-method-badge">
                                    {{ $methodLabel }}
                                </span>
                            </td>

                            <td>
                                <span class="badge {{ $statusClass }}">
                                    <span class="dot {{ $dotClass }}"></span>
                                    {{ $statusLabel }}
                                </span>
                            </td>

                            <td>
                                @if($payment->paid_at)
                                    <span class="payment-paid-at">
                                        {{ $payment->paid_at->format('d M Y, H:i') }}
                                    </span>
                                @else
                                    <span class="payment-empty">—</span>
                                @endif
                            </td>

                            <td class="text-right">
                                <a href="{{ route('admin.payments.show', $payment->id) }}" class="dash-edit-btn payment-view-btn">
                                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none"
                                         stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                                        <circle cx="12" cy="12" r="3"/>
                                    </svg>
                                    View
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="payment-pagination">
            {{ $payments->links() }}
        </div>
    @else
        <div class="payment-empty-state">
            <div class="payment-empty-icon">💳</div>
            <p class="payment-empty-title">No payments found</p>
            <p class="payment-empty-desc">
                Payments will appear here once customers make purchases.
            </p>
        </div>
    @endif
</div>

@push('styles')
<style>
    .dash-alert {
        padding: 14px 18px;
        border: var(--border-width) solid var(--border-color);
        border-radius: 12px;
        margin-bottom: 20px;
        font-weight: 700;
        box-shadow: 3px 3px 0 var(--color-black);
    }

    .dash-alert--success {
        background: #DCFCE7;
        color: #166534;
    }

    .dash-alert--error {
        background: #FEE2E2;
        color: #991B1B;
    }

    .payment-filter-card {
        margin-bottom: 24px;
    }

    .payment-section-title {
        margin-bottom: 0;
        font-family: var(--font-heading);
        font-weight: 800;
        color: var(--color-black);
    }

    .payment-filter-card .payment-section-title {
        margin-bottom: 18px;
    }

    .filter-form {
        margin-bottom: 0;
    }

    .filter-grid {
        display: grid;
        grid-template-columns: minmax(180px, 1fr) minmax(180px, 1fr) minmax(180px, 1fr) auto;
        gap: 16px;
        align-items: end;
    }

    .form-group {
        display: flex;
        flex-direction: column;
        min-width: 0;
    }

    .form-label {
        font-weight: 700;
        font-size: 0.85rem;
        margin-bottom: 7px;
        color: var(--color-black);
    }

    .form-input {
        width: 100%;
        padding: 11px 14px;
        border: var(--border-width) solid var(--border-color);
        border-radius: 9px;
        font-family: var(--font-body);
        font-size: 0.9rem;
        background: var(--color-white);
        color: var(--color-black);
        box-shadow: 2px 2px 0 var(--color-black);
        transition: all 0.2s ease;
    }

    .form-input:focus {
        outline: none;
        transform: translate(1px, 1px);
        box-shadow: 1px 1px 0 var(--color-black);
    }

    .filter-action-group {
        flex-direction: row;
        align-items: flex-end;
        justify-content: flex-end;
        gap: 10px;
        white-space: nowrap;
    }

    .filter-btn {
        min-height: 44px;
        padding: 10px 18px;
        border: var(--border-width) solid var(--border-color);
        border-radius: 9px;
        font-family: var(--font-heading);
        font-weight: 700;
        font-size: 0.9rem;
        cursor: pointer;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        box-shadow: 3px 3px 0 var(--color-black);
        transition: all 0.2s ease;
    }

    .filter-btn:hover {
        transform: translate(1px, 1px);
        box-shadow: 2px 2px 0 var(--color-black);
    }

    .filter-btn--primary {
        background: var(--color-coral);
        color: var(--color-white);
    }

    .filter-btn--secondary {
        background: var(--color-white);
        color: var(--color-black);
    }

    .payment-table-card {
        overflow: hidden;
    }

    .payment-table-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        margin-bottom: 18px;
    }

    .payment-subtitle {
        margin: 6px 0 0;
        color: #777;
        font-size: 0.85rem;
    }

    .payment-export-btn {
        white-space: nowrap;
    }

    .payment-table-wrap {
        width: 100%;
        overflow-x: auto;
        border: 0;
    }

    .payment-table {
        width: 100%;
        min-width: 980px;
        border-collapse: collapse;
    }

    .payment-table thead th {
        padding: 14px 12px;
        font-family: var(--font-heading);
        font-size: 0.78rem;
        font-weight: 800;
        color: #666;
        text-transform: uppercase;
        letter-spacing: 0.02em;
        border-bottom: 2px solid var(--border-color);
        white-space: nowrap;
        vertical-align: middle;
    }

    .payment-table tbody td {
        padding: 14px 12px;
        border-bottom: 1px solid #e5e5e5;
        vertical-align: middle;
        font-size: 0.9rem;
    }

    .payment-table tbody tr:last-child td {
        border-bottom: 0;
    }

    .payment-table tbody tr:hover {
        background: rgba(255, 248, 235, 0.7);
    }

    .text-right {
        text-align: right;
    }

    .payment-id {
        color: #777;
        font-size: 0.8rem;
        font-weight: 700;
    }

    .payment-order-number {
        font-family: var(--font-heading);
        font-weight: 800;
        font-size: 0.88rem;
        color: var(--color-black);
        white-space: nowrap;
    }

    .payment-date {
        margin-top: 4px;
        color: #777;
        font-size: 0.75rem;
        white-space: nowrap;
    }

    .payment-customer-name {
        font-weight: 800;
        font-size: 0.88rem;
        color: var(--color-black);
        white-space: nowrap;
    }

    .payment-customer-email {
        margin-top: 4px;
        color: #777;
        font-size: 0.75rem;
        word-break: break-all;
    }

    .payment-amount {
        display: inline-block;
        color: var(--color-coral);
        font-weight: 900;
        font-size: 0.95rem;
        white-space: nowrap;
    }

    .payment-method-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 6px 11px;
        border: 2px solid var(--border-color);
        border-radius: 999px;
        background: var(--color-pastel-blue);
        color: var(--color-black);
        font-size: 0.74rem;
        font-weight: 800;
        line-height: 1;
        white-space: nowrap;
        box-shadow: 2px 2px 0 var(--color-black);
    }

    .badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        padding: 7px 12px;
        border: 2px solid var(--border-color);
        border-radius: 999px;
        font-family: var(--font-heading);
        font-size: 0.74rem;
        font-weight: 800;
        text-transform: uppercase;
        line-height: 1;
        white-space: nowrap;
    }

    .badge--green {
        background: var(--color-pastel-green);
        color: var(--color-black);
    }

    .badge--yellow {
        background: var(--color-pastel-yellow);
        color: var(--color-black);
    }

    .badge--red {
        background: #FFB5B5;
        color: var(--color-black);
    }

    .badge--gray {
        background: #eeeeee;
        color: var(--color-black);
    }

    .dot {
        width: 7px;
        height: 7px;
        display: inline-block;
        border-radius: 999px;
        flex: 0 0 auto;
    }

    .dot--green {
        background: #22c55e;
    }

    .dot--yellow {
        background: #f59e0b;
    }

    .dot--red {
        background: #ef4444;
    }

    .dot--gray {
        background: #888;
    }

    .payment-paid-at {
        display: inline-block;
        font-size: 0.84rem;
        color: var(--color-black);
        white-space: nowrap;
    }

    .payment-empty {
        color: #888;
        font-size: 0.9rem;
    }

    .payment-view-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        white-space: nowrap;
    }

    .payment-pagination {
        margin-top: 20px;
    }

    .payment-empty-state {
        text-align: center;
        padding: 46px 20px;
        color: #888;
    }

    .payment-empty-icon {
        font-size: 3rem;
        margin-bottom: 16px;
    }

    .payment-empty-title {
        font-size: 1.1rem;
        font-weight: 800;
        color: var(--color-black);
        margin-bottom: 8px;
    }

    .payment-empty-desc {
        font-size: 0.9rem;
        margin: 0;
    }

    @media (max-width: 1100px) {
        .filter-grid {
            grid-template-columns: repeat(2, minmax(180px, 1fr));
        }

        .filter-action-group {
            justify-content: flex-start;
        }
    }

    @media (max-width: 768px) {
        .filter-grid {
            grid-template-columns: 1fr;
        }

        .filter-action-group {
            width: 100%;
            flex-direction: row;
        }

        .filter-btn {
            flex: 1;
        }

        .payment-table-header {
            align-items: flex-start;
            flex-direction: column;
        }

        .payment-export-btn {
            width: 100%;
            justify-content: center;
        }
    }
</style>
@endpush

@endsection