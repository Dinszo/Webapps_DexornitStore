@extends('admin.layouts.admin')

@section('title', 'Sales Reports')
@section('page-title', 'Sales Reports')

@section('content')

<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:24px; flex-wrap:wrap; gap:12px;">
    <p style="color:#666; font-size:0.95rem;">
        Generate comprehensive sales reports for any date range and export to PDF or Excel.
    </p>
</div>

<!-- Report Generation Form -->
<div style="background:var(--color-white); border:var(--border-width) solid var(--border-color); border-radius:14px; padding:32px; box-shadow:var(--shadow-brutal); max-width:800px; margin:0 auto;">
    
    <div style="text-align:center; margin-bottom:32px;">
        <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" style="margin:0 auto 16px; color:var(--color-pastel-purple);">
            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
            <polyline points="14 2 14 8 20 8"/>
            <line x1="16" y1="13" x2="8" y2="13"/>
            <line x1="16" y1="17" x2="8" y2="17"/>
            <polyline points="10 9 9 9 8 9"/>
        </svg>
        <h2 style="font-family:var(--font-heading); font-size:1.5rem; margin-bottom:8px; color:var(--color-black);">
            Generate Sales Report
        </h2>
        <p style="color:#666; font-size:0.9rem;">
            Select a date range to generate detailed sales analytics
        </p>
    </div>

    @if(session('error'))
        <div style="padding:16px; background:#FFB5B5; border:2px solid var(--border-color); border-radius:8px; margin-bottom:24px;">
            <p style="color:var(--color-black); font-weight:600; margin:0;">
                ⚠️ {{ session('error') }}
            </p>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.reports.generate') }}">
        @csrf
        
        <div style="display:grid; grid-template-columns:1fr 1fr; gap:20px; margin-bottom:24px;">
            <!-- Start Date -->
            <div>
                <label for="start_date" style="display:block; font-weight:600; font-size:0.9rem; margin-bottom:8px; color:#555;">
                    Start Date
                </label>
                <input 
                    type="date" 
                    id="start_date" 
                    name="start_date" 
                    value="{{ old('start_date', now()->startOfMonth()->format('Y-m-d')) }}"
                    required
                    style="width:100%; padding:12px; border:2px solid var(--border-color); border-radius:8px; font-family:var(--font-body); background:var(--color-cream); font-size:0.95rem;"
                >
                @error('start_date')
                    <p style="color:#D32F2F; font-size:0.85rem; margin-top:6px;">{{ $message }}</p>
                @enderror
            </div>

            <!-- End Date -->
            <div>
                <label for="end_date" style="display:block; font-weight:600; font-size:0.9rem; margin-bottom:8px; color:#555;">
                    End Date
                </label>
                <input 
                    type="date" 
                    id="end_date" 
                    name="end_date" 
                    value="{{ old('end_date', now()->format('Y-m-d')) }}"
                    required
                    style="width:100%; padding:12px; border:2px solid var(--border-color); border-radius:8px; font-family:var(--font-body); background:var(--color-cream); font-size:0.95rem;"
                >
                @error('end_date')
                    <p style="color:#D32F2F; font-size:0.85rem; margin-top:6px;">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <!-- Quick Date Range Buttons -->
        <div style="margin-bottom:24px;">
            <label style="display:block; font-weight:600; font-size:0.9rem; margin-bottom:8px; color:#555;">
                Quick Ranges
            </label>
            <div style="display:flex; gap:8px; flex-wrap:wrap;">
                <button type="button" onclick="setDateRange('today')" style="padding:8px 16px; background:var(--color-pastel-blue); border:2px solid var(--border-color); border-radius:6px; font-size:0.85rem; font-weight:600; cursor:pointer; transition:transform 0.1s;" onmouseover="this.style.transform='translateY(-2px)'" onmouseout="this.style.transform='translateY(0)'">
                    Today
                </button>
                <button type="button" onclick="setDateRange('week')" style="padding:8px 16px; background:var(--color-pastel-blue); border:2px solid var(--border-color); border-radius:6px; font-size:0.85rem; font-weight:600; cursor:pointer; transition:transform 0.1s;" onmouseover="this.style.transform='translateY(-2px)'" onmouseout="this.style.transform='translateY(0)'">
                    This Week
                </button>
                <button type="button" onclick="setDateRange('month')" style="padding:8px 16px; background:var(--color-pastel-blue); border:2px solid var(--border-color); border-radius:6px; font-size:0.85rem; font-weight:600; cursor:pointer; transition:transform 0.1s;" onmouseover="this.style.transform='translateY(-2px)'" onmouseout="this.style.transform='translateY(0)'">
                    This Month
                </button>
                <button type="button" onclick="setDateRange('quarter')" style="padding:8px 16px; background:var(--color-pastel-blue); border:2px solid var(--border-color); border-radius:6px; font-size:0.85rem; font-weight:600; cursor:pointer; transition:transform 0.1s;" onmouseover="this.style.transform='translateY(-2px)'" onmouseout="this.style.transform='translateY(0)'">
                    This Quarter
                </button>
                <button type="button" onclick="setDateRange('year')" style="padding:8px 16px; background:var(--color-pastel-blue); border:2px solid var(--border-color); border-radius:6px; font-size:0.85rem; font-weight:600; cursor:pointer; transition:transform 0.1s;" onmouseover="this.style.transform='translateY(-2px)'" onmouseout="this.style.transform='translateY(0)'">
                    This Year
                </button>
            </div>
        </div>

        <!-- Submit Button -->
        <button type="submit" class="admin-header__btn admin-header__btn--primary" style="width:100%; padding:14px; font-size:1rem; justify-content:center;">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                <polyline points="7 10 12 15 17 10"/>
                <line x1="12" y1="15" x2="12" y2="3"/>
            </svg>
            Generate Report
        </button>
    </form>

</div>

<script>
function setDateRange(range) {
    const startInput = document.getElementById('start_date');
    const endInput = document.getElementById('end_date');
    const today = new Date();
    
    let startDate, endDate = today;
    
    switch(range) {
        case 'today':
            startDate = today;
            break;
        case 'week':
            startDate = new Date(today);
            startDate.setDate(today.getDate() - today.getDay());
            break;
        case 'month':
            startDate = new Date(today.getFullYear(), today.getMonth(), 1);
            break;
        case 'quarter':
            const quarter = Math.floor(today.getMonth() / 3);
            startDate = new Date(today.getFullYear(), quarter * 3, 1);
            break;
        case 'year':
            startDate = new Date(today.getFullYear(), 0, 1);
            break;
    }
    
    startInput.value = startDate.toISOString().split('T')[0];
    endInput.value = endDate.toISOString().split('T')[0];
}
</script>

@endsection
