@extends('admin.layouts.admin')

@section('title', 'Customer Details')
@section('page-title', 'Customer Details')

@section('content')

<div style="margin-bottom: 24px;">
    <a href="{{ route('admin.customers.index') }}" class="admin-header__btn admin-header__btn--secondary">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/>
        </svg>
        Back to Customers
    </a>
</div>

<!-- Customer Information Card -->
<div style="background: var(--color-white); border: var(--border-width) solid var(--border-color); border-radius: 12px; padding: 32px; margin-bottom: 32px; box-shadow: var(--shadow-brutal);">
    <div style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 24px; margin-bottom: 32px;">
        <div style="flex: 1; min-width: 250px;">
            <div style="display: flex; align-items: center; gap: 16px; margin-bottom: 20px;">
                <div style="width: 72px; height: 72px; background: var(--color-coral); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: 700; font-size: 2rem; border: 3px solid var(--border-color); box-shadow: 4px 4px 0px var(--color-black);">
                    {{ strtoupper(substr($customer->name, 0, 1)) }}
                </div>
                <div>
                    <h2 style="font-family: var(--font-heading); font-size: 1.8rem; font-weight: 700; margin-bottom: 4px;">{{ $customer->name }}</h2>
                    <p style="color: #666; font-size: 0.95rem;">{{ $customer->email }}</p>
                </div>
            </div>
        </div>
        
        <div style="display: flex; gap: 12px; align-items: center;">
            <span style="padding: 10px 20px; border-radius: 8px; font-size: 0.9rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; background: {{ $customer->status ? 'var(--color-pastel-green)' : '#FFB5B5' }}; border: 2.5px solid var(--border-color); box-shadow: 3px 3px 0px var(--color-black);">
                {{ $customer->status ? '✓ Active' : '✕ Disabled' }}
            </span>
            
            <button onclick="toggleCustomerStatus({{ $customer->id }}, '{{ $customer->name }}')" 
                    class="admin-header__btn"
                    style="background: {{ $customer->status ? '#FFB5B5' : 'var(--color-pastel-green)' }}; color: var(--color-black);">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="1" y="4" width="22" height="16" rx="2" ry="2"/>
                    <line x1="1" y1="10" x2="23" y2="10"/>
                </svg>
                {{ $customer->status ? 'Disable Account' : 'Enable Account' }}
            </button>
        </div>
    </div>

    <!-- Customer Stats -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px;">
        <div style="padding: 20px; background: var(--color-pastel-blue); border: 2.5px solid var(--border-color); border-radius: 10px; box-shadow: 3px 3px 0px var(--color-black);">
            <div style="font-size: 0.85rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em; color: #555; margin-bottom: 8px;">Registration Date</div>
            <div style="font-family: var(--font-heading); font-size: 1.3rem; font-weight: 700; color: var(--color-black);">
                {{ $customer->created_at->format('d M Y') }}
            </div>
        </div>

        <div style="padding: 20px; background: var(--color-pastel-purple); border: 2.5px solid var(--border-color); border-radius: 10px; box-shadow: 3px 3px 0px var(--color-black);">
            <div style="font-size: 0.85rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em; color: #555; margin-bottom: 8px;">Total Orders</div>
            <div style="font-family: var(--font-heading); font-size: 1.3rem; font-weight: 700; color: var(--color-black);">
                {{ $orders->count() }}
            </div>
        </div>

        <div style="padding: 20px; background: var(--color-pastel-green); border: 2.5px solid var(--border-color); border-radius: 10px; box-shadow: 3px 3px 0px var(--color-black);">
            <div style="font-size: 0.85rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em; color: #555; margin-bottom: 8px;">Total Spending</div>
            <div style="font-family: var(--font-heading); font-size: 1.3rem; font-weight: 700; color: var(--color-black);">
                Rp {{ number_format($totalSpending, 0, ',', '.') }}
            </div>
        </div>

        <div style="padding: 20px; background: var(--color-pastel-yellow); border: 2.5px solid var(--border-color); border-radius: 10px; box-shadow: 3px 3px 0px var(--color-black);">
            <div style="font-size: 0.85rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em; color: #555; margin-bottom: 8px;">Member Since</div>
            <div style="font-family: var(--font-heading); font-size: 1.3rem; font-weight: 700; color: var(--color-black);">
                {{ $customer->created_at->diffForHumans() }}
            </div>
        </div>
    </div>
</div>

<!-- Order History -->
<div style="background: var(--color-white); border: var(--border-width) solid var(--border-color); border-radius: 12px; padding: 32px; box-shadow: var(--shadow-brutal);">
    <h3 style="font-family: var(--font-heading); font-size: 1.5rem; font-weight: 700; margin-bottom: 24px; display: flex; align-items: center; gap: 12px;">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/>
        </svg>
        Order History
    </h3>

    @if($orders->isEmpty())
        <div style="text-align: center; padding: 40px 20px; color: #999;">
            <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="#ccc" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="margin: 0 auto 12px;">
                <circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/>
            </svg>
            <p style="font-size: 1rem;">No orders yet</p>
        </div>
    @else
        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: separate; border-spacing: 0;">
                <thead>
                    <tr style="background: var(--color-cream); border-bottom: 2.5px solid var(--border-color);">
                        <th style="padding: 14px 16px; text-align: left; font-family: var(--font-heading); font-weight: 700; font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.05em;">Order Number</th>
                        <th style="padding: 14px 16px; text-align: left; font-family: var(--font-heading); font-weight: 700; font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.05em;">Date</th>
                        <th style="padding: 14px 16px; text-align: right; font-family: var(--font-heading); font-weight: 700; font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.05em;">Total Amount</th>
                        <th style="padding: 14px 16px; text-align: center; font-family: var(--font-heading); font-weight: 700; font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.05em;">Status</th>
                        <th style="padding: 14px 16px; text-align: center; font-family: var(--font-heading); font-weight: 700; font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.05em;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($orders as $order)
                        <tr style="border-bottom: 2px solid #eee;">
                            <td style="padding: 14px 16px; font-weight: 600; font-family: monospace;">{{ $order->order_number }}</td>
                            <td style="padding: 14px 16px; color: #666; font-size: 0.9rem;">{{ $order->created_at->format('d M Y, H:i') }}</td>
                            <td style="padding: 14px 16px; text-align: right; font-weight: 700; color: var(--color-coral);">
                                Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                            </td>
                            <td style="padding: 14px 16px; text-align: center;">
                                @php
                                    $statusColors = [
                                        'pending' => 'background: var(--color-pastel-yellow); color: #856404;',
                                        'paid' => 'background: var(--color-pastel-blue); color: #004085;',
                                        'completed' => 'background: var(--color-pastel-green); color: #155724;',
                                        'cancelled' => 'background: #FFB5B5; color: #721c24;',
                                    ];
                                @endphp
                                <span style="display: inline-block; padding: 6px 12px; border-radius: 6px; font-size: 0.75rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; border: 2px solid var(--border-color); {{ $statusColors[$order->status] ?? '' }}">
                                    {{ ucfirst($order->status) }}
                                </span>
                            </td>
                            <td style="padding: 14px 16px; text-align: center;">
                                <a href="{{ route('admin.orders.show', $order) }}" 
                                   style="padding: 8px 14px; background: var(--color-pastel-purple); color: var(--color-black); border: 2px solid var(--border-color); border-radius: 6px; text-decoration: none; font-weight: 600; font-size: 0.8rem; display: inline-flex; align-items: center; gap: 6px; box-shadow: 2px 2px 0px var(--color-black); transition: all 0.2s;"
                                   onmouseover="this.style.transform='translate(1px, 1px)'; this.style.boxShadow='1px 1px 0px var(--color-black)';"
                                   onmouseout="this.style.transform=''; this.style.boxShadow='2px 2px 0px var(--color-black)';">
                                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                                        <circle cx="12" cy="12" r="3"/>
                                    </svg>
                                    View Details
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>

@endsection

@push('scripts')
<script>
function toggleCustomerStatus(customerId, customerName) {
    if (!confirm(`Are you sure you want to toggle the account status for ${customerName}?`)) {
        return;
    }

    fetch(`/admin/customers/${customerId}/toggle-status`, {
        method: 'PATCH',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showToast('success', 'Success!', data.message);
            // Reload page to reflect changes
            setTimeout(() => location.reload(), 1000);
        } else {
            showToast('error', 'Error!', data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showToast('error', 'Error!', 'Failed to toggle customer status.');
    });
}
</script>
@endpush
