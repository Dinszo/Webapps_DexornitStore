@extends('admin.layouts.admin')

@section('title', 'Customer Management')
@section('page-title', 'Customers')

@section('content')

<div style="margin-bottom: 24px;">
    <!-- Search Form -->
    <form method="GET" action="{{ route('admin.customers.index') }}" style="display: flex; gap: 12px; align-items: center; flex-wrap: wrap;">
        <input 
            type="text" 
            name="search" 
            value="{{ request('search') }}" 
            placeholder="Search by name or email..." 
            style="flex: 1; min-width: 250px; padding: 12px 16px; border: var(--border-width) solid var(--border-color); border-radius: 8px; font-family: var(--font-body); font-size: 0.95rem; background: var(--color-white); box-shadow: 3px 3px 0px var(--color-black);">
        
        <button type="submit" class="admin-header__btn">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
            </svg>
            Search
        </button>

        @if(request('search'))
            <a href="{{ route('admin.customers.index') }}" class="admin-header__btn admin-header__btn--secondary">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>
                </svg>
                Clear
            </a>
        @endif
    </form>
</div>

@if($customers->isEmpty())
    <div style="text-align: center; padding: 60px 20px; background: var(--color-white); border: var(--border-width) solid var(--border-color); border-radius: 12px; box-shadow: var(--shadow-brutal);">
        <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="#ccc" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="margin: 0 auto 16px;">
            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
            <circle cx="9" cy="7" r="4"/>
            <path d="M23 21v-2a4 4 0 0 0-3-3.87"/>
            <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
        </svg>
        <p style="font-size: 1.1rem; color: #666; font-weight: 500;">
            @if(request('search'))
                No customers found matching "{{ request('search') }}"
            @else
                No customers yet
            @endif
        </p>
    </div>
@else
    <div style="overflow-x: auto;">
        <table style="width: 100%; border-collapse: separate; border-spacing: 0; background: var(--color-white); border: var(--border-width) solid var(--border-color); border-radius: 12px; overflow: hidden; box-shadow: var(--shadow-brutal);">
            <thead>
                <tr style="background: var(--color-pastel-blue); border-bottom: var(--border-width) solid var(--border-color);">
                    <th style="padding: 16px 20px; text-align: left; font-family: var(--font-heading); font-weight: 700; font-size: 0.9rem; text-transform: uppercase; letter-spacing: 0.05em;">Name</th>
                    <th style="padding: 16px 20px; text-align: left; font-family: var(--font-heading); font-weight: 700; font-size: 0.9rem; text-transform: uppercase; letter-spacing: 0.05em;">Email</th>
                    <th style="padding: 16px 20px; text-align: center; font-family: var(--font-heading); font-weight: 700; font-size: 0.9rem; text-transform: uppercase; letter-spacing: 0.05em;">Status</th>
                    <th style="padding: 16px 20px; text-align: center; font-family: var(--font-heading); font-weight: 700; font-size: 0.9rem; text-transform: uppercase; letter-spacing: 0.05em;">Registration Date</th>
                    <th style="padding: 16px 20px; text-align: center; font-family: var(--font-heading); font-weight: 700; font-size: 0.9rem; text-transform: uppercase; letter-spacing: 0.05em;">Total Orders</th>
                    <th style="padding: 16px 20px; text-align: center; font-family: var(--font-heading); font-weight: 700; font-size: 0.9rem; text-transform: uppercase; letter-spacing: 0.05em;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($customers as $customer)
                    <tr style="border-bottom: var(--border-width) solid var(--border-color); transition: background 0.2s;" onmouseover="this.style.background='var(--color-cream)'" onmouseout="this.style.background='transparent'">
                        <td style="padding: 16px 20px; font-weight: 600;">{{ $customer->name }}</td>
                        <td style="padding: 16px 20px; color: #666;">{{ $customer->email }}</td>
                        <td style="padding: 16px 20px; text-align: center;">
                            <span style="display: inline-block; padding: 6px 12px; border-radius: 6px; font-size: 0.8rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; background: {{ $customer->status ? 'var(--color-pastel-green)' : '#FFB5B5' }}; border: 2px solid var(--border-color);">
                                {{ $customer->status ? 'Active' : 'Disabled' }}
                            </span>
                        </td>
                        <td style="padding: 16px 20px; text-align: center; color: #666; font-size: 0.9rem;">
                            {{ $customer->created_at->format('d M Y') }}
                        </td>
                        <td style="padding: 16px 20px; text-align: center; font-weight: 700; color: var(--color-coral);">
                            {{ $customer->total_orders }}
                        </td>
                        <td style="padding: 16px 20px; text-align: center;">
                            <div style="display: flex; gap: 8px; justify-content: center; align-items: center;">
                                <a href="{{ route('admin.customers.show', $customer) }}" 
                                   style="padding: 8px 12px; background: var(--color-pastel-purple); color: var(--color-black); border: 2px solid var(--border-color); border-radius: 6px; text-decoration: none; font-weight: 600; font-size: 0.85rem; display: inline-flex; align-items: center; gap: 6px; transition: all 0.2s; box-shadow: 2px 2px 0px var(--color-black);"
                                   onmouseover="this.style.transform='translate(1px, 1px)'; this.style.boxShadow='1px 1px 0px var(--color-black)';"
                                   onmouseout="this.style.transform=''; this.style.boxShadow='2px 2px 0px var(--color-black)';">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                                        <circle cx="12" cy="12" r="3"/>
                                    </svg>
                                    View
                                </a>
                                
                                <button onclick="toggleCustomerStatus({{ $customer->id }}, '{{ $customer->name }}')" 
                                        class="toggle-status-btn"
                                        data-customer-id="{{ $customer->id }}"
                                        style="padding: 8px 12px; background: {{ $customer->status ? '#FFB5B5' : 'var(--color-pastel-green)' }}; color: var(--color-black); border: 2px solid var(--border-color); border-radius: 6px; font-weight: 600; font-size: 0.85rem; cursor: pointer; display: inline-flex; align-items: center; gap: 6px; transition: all 0.2s; box-shadow: 2px 2px 0px var(--color-black);"
                                        onmouseover="this.style.transform='translate(1px, 1px)'; this.style.boxShadow='1px 1px 0px var(--color-black)';"
                                        onmouseout="this.style.transform=''; this.style.boxShadow='2px 2px 0px var(--color-black)';">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <rect x="1" y="4" width="22" height="16" rx="2" ry="2"/>
                                        <line x1="1" y1="10" x2="23" y2="10"/>
                                    </svg>
                                    {{ $customer->status ? 'Disable' : 'Enable' }}
                                </button>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div style="margin-top: 24px;">
        {{ $customers->links() }}
    </div>
@endif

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
