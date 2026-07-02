@extends('admin.layouts.admin')

@section('title', 'Bulk Upload Digital Stock')
@section('page-title', 'Bulk Upload')

@section('content')

<div style="max-width:900px;">
    <div style="margin-bottom:24px;">
        <a href="{{ route('admin.stock.index') }}" style="display:inline-flex; align-items:center; gap:8px; padding:8px 16px; background:var(--color-white); border:2px solid var(--border-color); border-radius:8px; text-decoration:none; color:var(--color-black); font-weight:600; font-size:0.9rem;">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/>
            </svg>
            Back to Stock List
        </a>
    </div>

    <!-- Instructions -->
    <div style="background:var(--color-pastel-blue); border:var(--border-width) solid var(--border-color); border-radius:14px; padding:24px; margin-bottom:24px; box-shadow:var(--shadow-brutal);">
        <h3 style="font-family:var(--font-heading); font-size:1.2rem; font-weight:700; margin-bottom:16px; display:flex; align-items:center; gap:10px;">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/>
            </svg>
            How to use Bulk Upload
        </h3>
        <ol style="padding-left:20px; line-height:1.8; color:#333;">
            <li><strong>Prepare your CSV file</strong> with one content value per line (e.g., voucher codes, license keys, or download links)</li>
            <li><strong>Select the product variant</strong> that these stock items belong to</li>
            <li><strong>Choose the content type</strong> (voucher code, license key, or download link)</li>
            <li><strong>Upload your CSV file</strong> and all items will be imported automatically</li>
        </ol>
        
        <div style="margin-top:16px; padding:12px; background:var(--color-white); border:2px solid var(--border-color); border-radius:8px;">
            <strong>CSV Format Example:</strong>
            <pre style="margin-top:8px; padding:12px; background:var(--color-cream); border-radius:6px; font-family:monospace; font-size:0.85rem; overflow-x:auto;">Content Value
VOUCHER-ABC-123
VOUCHER-DEF-456
VOUCHER-GHI-789</pre>
            <small style="color:#666; display:block; margin-top:8px;">
                Note: The first row (header) will be skipped automatically. Each subsequent row should contain one content value.
            </small>
        </div>
    </div>

    <!-- Upload Form -->
    <form method="POST" action="{{ route('admin.stock.bulk-store') }}" enctype="multipart/form-data" style="background:var(--color-white); border:var(--border-width) solid var(--border-color); border-radius:14px; padding:32px; box-shadow:var(--shadow-brutal);">
        @csrf

        <h2 style="font-family:var(--font-heading); font-size:1.5rem; font-weight:700; margin-bottom:24px; color:var(--color-coral);">Upload Details</h2>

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

        <!-- CSV File Upload -->
        <div style="margin-bottom:32px;">
            <label style="display:block; font-weight:600; font-size:0.9rem; margin-bottom:8px; color:#333;">
                CSV File <span style="color:var(--color-coral);">*</span>
            </label>
            <div style="position:relative;">
                <input type="file" name="csv_file" accept=".csv,.txt" required id="csvFile" style="width:100%; padding:12px 16px; border:2px solid var(--border-color); border-radius:10px; font-family:var(--font-body); font-size:0.95rem; background:var(--color-cream); cursor:pointer;">
                <div id="fileName" style="margin-top:8px; font-size:0.85rem; color:#666;"></div>
            </div>
            <small style="color:#666; font-size:0.85rem; margin-top:4px; display:block;">
                Upload a CSV file (max 10MB). Each row should contain one content value.
            </small>
            @error('csv_file')
                <span style="color:var(--color-coral); font-size:0.85rem; margin-top:4px; display:block;">{{ $message }}</span>
            @enderror
        </div>

        <!-- Submit Button -->
        <div style="display:flex; gap:12px;">
            <button type="submit" class="admin-header__btn">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/>
                </svg>
                Import Stock
            </button>
            <a href="{{ route('admin.stock.index') }}" class="admin-header__btn admin-header__btn--secondary" style="text-decoration:none;">
                Cancel
            </a>
        </div>
    </form>
</div>

@endsection

@push('scripts')
<script>
document.getElementById('csvFile').addEventListener('change', function(e) {
    const fileName = e.target.files[0]?.name;
    const fileNameDisplay = document.getElementById('fileName');
    if (fileName) {
        fileNameDisplay.textContent = `Selected: ${fileName}`;
        fileNameDisplay.style.color = 'var(--color-coral)';
        fileNameDisplay.style.fontWeight = '600';
    } else {
        fileNameDisplay.textContent = '';
    }
});
</script>
@endpush
