@extends('admin.layouts.admin')

@section('title', 'Sales Report')
@section('page-title', 'Sales Report')

@section('content')

<!-- Report Header -->
<div style="background:var(--color-white); border:var(--border-width) solid var(--border-color); border-radius:14px; padding:24px; margin-bottom:24px; box-shadow:var(--shadow-brutal);">
    <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:16px;">
        <div>
            <h2 style="font-family:var(--font-heading); font-size:1.3rem; margin-bottom:8px; color:var(--color-black);">
                Sales Report
            </h2>
            <p style="color:#666; font-size:0.95rem;">
                Period: <strong>{{ $reportData['start_date'] }}</strong> to <strong>{{ $reportData['end_date'] }}</strong>
            </p>
        </div>
        
        <div style="display:flex; gap:12px; flex-wrap:wrap;">
            <a href="{{ route('admin.reports.index') }}" class="admin-header__btn admin-header__btn--secondary" style="text-decoration:none;">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/>
                </svg>
                New Report
            </a>
            
            <form method="POST" action="{{ route('admin.reports.export.pdf') }}" style="display:inline;">
                @csrf
                <input type="hidden" name="start_date" value="{{ $reportData['start_date'] }}">
                <input type="hidden" name="end_date" value="{{ $reportData['end_date'] }}">
                <button type="submit" class="admin-header__btn admin-header__btn--primary">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                        <polyline points="14 2 14 8 20 8"/>
                    </svg>
                    Export PDF
                </button>
            </form>
            
            <form method="POST" action="{{ route('admin.reports.export.excel') }}" style="display:inline;">
                @csrf
                <input type="hidden" name="start_date" value="{{ $reportData['start_date'] }}">
                <input type="hidden" name="end_date" value="{{ $reportData['end_date'] }}">
                <button type="submit" class="admin-header__btn admin-header__btn--primary">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="3" width="18" height="18" rx="2" ry="2"/>
                        <line x1="3" y1="9" x2="21" y2="9"/>
                        <line x1="9" y1="21" x2="9" y2="9"/>
                    </svg>
                    Export Excel
                </button>
            </form>
        </div>
    </div>
</div>

<!-- Summary Statistics -->
<div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(250px, 1fr)); gap:20px; margin-bottom:24px;">
    <!-- Total Orders -->
    <div style="background:var(--color-pastel-blue); border:var(--border-width) solid var(--border-color); border-radius:14px; padding:24px; box-shadow:var(--shadow-brutal);">
        <div style="display:flex; align-items:center; gap:12px; margin-bottom:8px;">
            <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/>
            </svg>
            <h3 style="font-family:var(--font-heading); font-size:0.85rem; text-transform:uppercase; color:#666; font-weight:700;">
                Total Orders
            </h3>
        </div>
        <p style="font-family:var(--font-heading); font-size:2rem; font-weight:700; margin:0; color:var(--color-black);">
            {{ number_format($reportData['total_orders']) }}
        </p>
    </div>

    <!-- Total Revenue -->
    <div style="background:var(--color-pastel-green); border:var(--border-width) solid var(--border-color); border-radius:14px; padding:24px; box-shadow:var(--shadow-brutal);">
        <div style="display:flex; align-items:center; gap:12px; margin-bottom:8px;">
            <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/>
            </svg>
            <h3 style="font-family:var(--font-heading); font-size:0.85rem; text-transform:uppercase; color:#666; font-weight:700;">
                Total Revenue
            </h3>
        </div>
        <p style="font-family:var(--font-heading); font-size:2rem; font-weight:700; margin:0; color:var(--color-black);">
            Rp {{ number_format($reportData['total_revenue'], 0, ',', '.') }}
        </p>
    </div>

    <!-- Average Order Value -->
    <div style="background:var(--color-pastel-purple); border:var(--border-width) solid var(--border-color); border-radius:14px; padding:24px; box-shadow:var(--shadow-brutal);">
        <div style="display:flex; align-items:center; gap:12px; margin-bottom:8px;">
            <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M21 12a9 9 0 0 1-9 9m9-9a9 9 0 0 0-9-9m9 9H3m9 9a9 9 0 0 1-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 0 1 9-9"/>
            </svg>
            <h3 style="font-family:var(--font-heading); font-size:0.85rem; text-transform:uppercase; color:#666; font-weight:700;">
                Avg Order Value
            </h3>
        </div>
        <p style="font-family:var(--font-heading); font-size:2rem; font-weight:700; margin:0; color:var(--color-black);">
            Rp {{ number_format($reportData['average_order_value'], 0, ',', '.') }}
        </p>
    </div>
</div>

<!-- Product Breakdown -->
<div style="background:var(--color-white); border:var(--border-width) solid var(--border-color); border-radius:14px; overflow:hidden; box-shadow:var(--shadow-brutal); margin-bottom:24px;">
    <div style="padding:20px; background:var(--color-pastel-yellow); border-bottom:var(--border-width) solid var(--border-color);">
        <h3 style="font-family:var(--font-heading); font-size:1.2rem; margin:0; color:var(--color-black);">
            Sales by Product
        </h3>
    </div>
    
    @if(count($reportData['product_breakdown']) > 0)
        <div style="overflow-x:auto;">
            <table style="width:100%; border-collapse:collapse;">
                <thead style="background:var(--color-cream);">
                    <tr>
                        <th style="padding:14px 20px; text-align:left; font-family:var(--font-heading); font-weight:700; border-bottom:var(--border-width) solid var(--border-color);">Product</th>
                        <th style="padding:14px 20px; text-align:center; font-family:var(--font-heading); font-weight:700; border-bottom:var(--border-width) solid var(--border-color);">Units Sold</th>
                        <th style="padding:14px 20px; text-align:right; font-family:var(--font-heading); font-weight:700; border-bottom:var(--border-width) solid var(--border-color);">Revenue</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($reportData['product_breakdown'] as $product)
                        <tr style="border-bottom:2px solid var(--color-cream);">
                            <td style="padding:14px 20px; font-weight:600;">
                                {{ $product['product_name'] }}
                            </td>
                            <td style="padding:14px 20px; text-align:center; font-family:monospace;">
                                {{ number_format($product['units_sold']) }}
                            </td>
                            <td style="padding:14px 20px; text-align:right; font-weight:600; color:var(--color-black);">
                                Rp {{ number_format($product['revenue'], 0, ',', '.') }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <div style="padding:40px; text-align:center; color:#999;">
            <p style="font-weight:600; margin-bottom:4px;">No product sales found</p>
            <p style="font-size:0.9rem;">No products were sold during this period.</p>
        </div>
    @endif
</div>

<!-- Payment Method Breakdown -->
<div style="background:var(--color-white); border:var(--border-width) solid var(--border-color); border-radius:14px; overflow:hidden; box-shadow:var(--shadow-brutal);">
    <div style="padding:20px; background:var(--color-pastel-blue); border-bottom:var(--border-width) solid var(--border-color);">
        <h3 style="font-family:var(--font-heading); font-size:1.2rem; margin:0; color:var(--color-black);">
            Sales by Payment Method
        </h3>
    </div>
    
    @if(count($reportData['payment_method_breakdown']) > 0)
        <div style="overflow-x:auto;">
            <table style="width:100%; border-collapse:collapse;">
                <thead style="background:var(--color-cream);">
                    <tr>
                        <th style="padding:14px 20px; text-align:left; font-family:var(--font-heading); font-weight:700; border-bottom:var(--border-width) solid var(--border-color);">Payment Method</th>
                        <th style="padding:14px 20px; text-align:center; font-family:var(--font-heading); font-weight:700; border-bottom:var(--border-width) solid var(--border-color);">Total Orders</th>
                        <th style="padding:14px 20px; text-align:right; font-family:var(--font-heading); font-weight:700; border-bottom:var(--border-width) solid var(--border-color);">Total Revenue</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($reportData['payment_method_breakdown'] as $payment)
                        <tr style="border-bottom:2px solid var(--color-cream);">
                            <td style="padding:14px 20px; font-weight:600; text-transform:uppercase;">
                                {{ str_replace('_', ' ', $payment['payment_method']) }}
                            </td>
                            <td style="padding:14px 20px; text-align:center; font-family:monospace;">
                                {{ number_format($payment['total_orders']) }}
                            </td>
                            <td style="padding:14px 20px; text-align:right; font-weight:600; color:var(--color-black);">
                                Rp {{ number_format($payment['total_revenue'], 0, ',', '.') }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <div style="padding:40px; text-align:center; color:#999;">
            <p style="font-weight:600; margin-bottom:4px;">No payment data found</p>
            <p style="font-size:0.9rem;">No payments were processed during this period.</p>
        </div>
    @endif
</div>

@endsection
