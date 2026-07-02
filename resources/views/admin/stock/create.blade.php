@extends('admin.layouts.admin')

@section('title', 'Add Digital Stock')
@section('page-title', 'Add Digital Stock')

@section('content')

<div style="max-width:800px;">
    <div style="margin-bottom:24px;">
        <a href="{{ route('admin.stock.index') }}" style="display:inline-flex; align-items:center; gap:8px; padding:8px 16px; background:var(--color-white); border:2px solid var(--border-color); border-radius:8px; text-decoration:none; color:var(--color-black); font-weight:600; font-size:0.9rem;">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/>
            </svg>
            Back to Stock List
        </a>
    </div>

    <form method="POST" action="{{ route('admin.stock.store') }}" style="background:var(--color-white); border:var(--border-width) solid var(--border-color); border-radius:14px; padding:32px; box-shadow:var(--shadow-brutal);">
        @csrf

        <h2 style="font-family:var(--font-heading); font-size:1.5rem; font-weight:700; margin-bottom:24px; color:var(--color-coral);">Digital Stock Details</h2>

        <!-- Product Variant -->
        <div style="margin-bottom:24px;">
            <label style="display:block; font-weight:600; font-size:0.9rem; margin-bottom:8px; color:#333;">
                Product Variant <span style="color:var(--color-coral);">*</span>
            </label>
            <select name="product_variant_id" required style="width:100%; padding:12px 16px; border:2px solid var(--border-color); border-radius:10px; font-family:var(--font-body); font-size:0.95rem; background:var(--color-cream);">
                <option value="">Select Product Variant</option>
                @foreach($products as $product)
                    <optgroup label="{{ $product->name }}">
                        @foreach($product->variants as $variant)
                            <option value="{{ $variant->id }}" {{ old('product_variant_id') == $variant->id ? 'selected' : '' }}>
                                {{ $variant->variant_name }} - Rp{{ number_format($variant->price, 0, ',', '.') }}
                            </option>
                        @endforeach
                    </optgroup>
                @endforeach
            </select>
            @error('product_variant_id')
                <span style="color:var(--color-coral); font-size:0.85rem; margin-top:4px; display:block;">{{ $message }}</span>
            @enderror
        </div>

        <!-- Content Type -->
        <div style="margin-bottom:24px;">
            <label style="display:block; font-weight:600; font-size:0.9rem; margin-bottom:8px; color:#333;">
                Content Type <span style="color:var(--color-coral);">*</span>
            </label>
            <select name="content_type" required style="width:100%; padding:12px 16px; border:2px solid var(--border-color); border-radius:10px; font-family:var(--font-body); font-size:0.95rem; background:var(--color-cream);">
                <option value="">Select Content Type</option>
                <option value="voucher_code" {{ old('content_type') == 'voucher_code' ? 'selected' : '' }}>Voucher Code</option>
                <option value="license_key" {{ old('content_type') == 'license_key' ? 'selected' : '' }}>License Key</option>
                <option value="download_link" {{ old('content_type') == 'download_link' ? 'selected' : '' }}>Download Link</option>
            </select>
            @error('content_type')
                <span style="color:var(--color-coral); font-size:0.85rem; margin-top:4px; display:block;">{{ $message }}</span>
            @enderror
        </div>

        <!-- Content Value -->
        <div style="margin-bottom:32px;">
            <label style="display:block; font-weight:600; font-size:0.9rem; margin-bottom:8px; color:#333;">
                Content Value <span style="color:var(--color-coral);">*</span>
            </label>
            <textarea name="content_value" required rows="4" placeholder="Enter voucher code, license key, or download link" style="width:100%; padding:12px 16px; border:2px solid var(--border-color); border-radius:10px; font-family:monospace; font-size:0.9rem; background:var(--color-cream); resize:vertical;">{{ old('content_value') }}</textarea>
            <small style="color:#666; font-size:0.85rem; margin-top:4px; display:block;">
                Enter the digital content that will be delivered to customers.
            </small>
            @error('content_value')
                <span style="color:var(--color-coral); font-size:0.85rem; margin-top:4px; display:block;">{{ $message }}</span>
            @enderror
        </div>

        <!-- Submit Button -->
        <div style="display:flex; gap:12px;">
            <button type="submit" class="admin-header__btn">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/>
                </svg>
                Create Stock
            </button>
            <a href="{{ route('admin.stock.index') }}" class="admin-header__btn admin-header__btn--secondary" style="text-decoration:none;">
                Cancel
            </a>
        </div>
    </form>
</div>

@endsection
