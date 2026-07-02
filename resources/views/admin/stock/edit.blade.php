@extends('admin.layouts.admin')

@section('title', 'Edit Stock - ' . $variant->variant_name)
@section('page-title', 'Edit Stock')

@section('content')
<!-- Back Button -->
<div style="margin-bottom: 24px;">
    <a href="{{ route('admin.stock.index') }}" style="display: inline-flex; align-items: center; gap: 8px; padding: 10px 20px; background: var(--color-white); border: 2px solid var(--border-color); border-radius: 8px; font-weight: 600; text-decoration: none; color: var(--color-black); box-shadow: 2px 2px 0px var(--color-black);">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M19 12H5M12 19l-7-7 7-7"/>
        </svg>
        Back to Stock List
    </a>
</div>

<!-- Product & Variant Info -->
<div style="background: var(--color-white); border: var(--border-width) solid var(--border-color); border-radius: 12px; padding: 24px; box-shadow: var(--shadow-brutal); margin-bottom: 24px;">
    <h3 style="font-family: var(--font-heading); font-size: 1.3rem; font-weight: 700; margin-bottom: 16px; color: var(--color-coral);">{{ $variant->product->name }}</h3>
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px;">
        <div>
            <div style="font-size: 0.8rem; color: #888; margin-bottom: 4px;">Variant Name</div>
            <div style="font-weight: 600; color: var(--color-black);">{{ $variant->variant_name }}</div>
        </div>
        <div>
            <div style="font-size: 0.8rem; color: #888; margin-bottom: 4px;">Price</div>
            <div style="font-weight: 600; color: var(--color-black);">Rp {{ number_format($variant->price, 0, ',', '.') }}</div>
        </div>
        <div>
            <div style="font-size: 0.8rem; color: #888; margin-bottom: 4px;">Category</div>
            <div style="font-weight: 600; color: var(--color-black);">{{ $variant->product->category->name ?? 'No Category' }}</div>
        </div>
    </div>
</div>

<!-- Stock Management -->
<div style="background: var(--color-white); border: var(--border-width) solid var(--border-color); border-radius: 12px; padding: 28px; box-shadow: var(--shadow-brutal);">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
        <h3 style="font-family: var(--font-heading); font-size: 1.3rem; font-weight: 700; margin: 0;">📦 Data Stock</h3>
        <button type="button" onclick="saveStocks()" id="save-btn" style="padding: 12px 24px; background: var(--color-coral); color: white; border: var(--border-width) solid var(--border-color); border-radius: 8px; font-size: 0.95rem; font-weight: 700; cursor: pointer; box-shadow: var(--shadow-brutal); transition: all 0.2s ease;">
            💾 Save Stocks
        </button>
    </div>
    
    <!-- Stock Summary -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 16px; margin-bottom: 24px;">
        <div style="background: var(--color-cream); border: var(--border-width) solid var(--border-color); border-radius: 10px; padding: 20px; text-align: center; box-shadow: 3px 3px 0px var(--color-black);">
            <div style="font-size: 0.85rem; color: #666; font-weight: 600; margin-bottom: 8px; text-transform: uppercase; letter-spacing: 0.5px;">Total</div>
            <div style="font-size: 2.2rem; font-weight: 700; color: var(--color-black);" id="total-count">{{ $variant->total_stock }}</div>
        </div>
        <div style="background: #E8F5E9; border: var(--border-width) solid var(--border-color); border-radius: 10px; padding: 20px; text-align: center; box-shadow: 3px 3px 0px var(--color-black);">
            <div style="font-size: 0.85rem; color: #2E7D32; font-weight: 600; margin-bottom: 8px; text-transform: uppercase; letter-spacing: 0.5px;">Available</div>
            <div style="font-size: 2.2rem; font-weight: 700; color: #4CAF50;" id="available-count">{{ $variant->available_stock }}</div>
        </div>
        <div style="background: #FFF3E0; border: var(--border-width) solid var(--border-color); border-radius: 10px; padding: 20px; text-align: center; box-shadow: 3px 3px 0px var(--color-black);">
            <div style="font-size: 0.85rem; color: #F57C00; font-weight: 600; margin-bottom: 8px; text-transform: uppercase; letter-spacing: 0.5px;">Reserved</div>
            <div style="font-size: 2.2rem; font-weight: 700; color: #FFC107;" id="reserved-count">{{ $variant->reserved_stock }}</div>
        </div>
        <div style="background: #E3F2FD; border: var(--border-width) solid var(--border-color); border-radius: 10px; padding: 20px; text-align: center; box-shadow: 3px 3px 0px var(--color-black);">
            <div style="font-size: 0.85rem; color: #1565C0; font-weight: 600; margin-bottom: 8px; text-transform: uppercase; letter-spacing: 0.5px;">Sold</div>
            <div style="font-size: 2.2rem; font-weight: 700; color: #2196F3;" id="sold-count">{{ $variant->sold_stock }}</div>
        </div>
    </div>

    <!-- Editable Stock Textarea -->
    <div style="background: var(--color-cream); border: var(--border-width) solid var(--border-color); border-radius: 10px; padding: 20px;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; flex-wrap: wrap; gap: 12px;">
            <p style="font-size: 0.9rem; color: #666; margin: 0;">
                💡 <strong>Format:</strong> <code style="background: var(--color-white); padding: 4px 8px; border-radius: 6px; border: 2px solid var(--border-color); font-size: 0.85rem;">email|password</code> atau <code style="background: var(--color-white); padding: 4px 8px; border-radius: 6px; border: 2px solid var(--border-color); font-size: 0.85rem;">license_code</code> (satu per baris)
            </p>
            <button type="button" onclick="loadStocks()" style="padding: 8px 16px; background: var(--color-pastel-blue); border: var(--border-width) solid var(--border-color); border-radius: 8px; font-size: 0.85rem; font-weight: 600; cursor: pointer; box-shadow: 2px 2px 0px var(--color-black); transition: all 0.2s ease;">
                🔄 Reload
            </button>
        </div>
        
        <textarea 
            id="stock-textarea" 
            placeholder="user@email.com|password123&#10;user2@email.com|pass456&#10;ABC-LICENSE-123&#10;&#10;Ketik langsung di sini untuk tambah/edit stock..."
            style="width: 100%; min-height: 300px; padding: 16px; border: var(--border-width) solid var(--border-color); border-radius: 8px; font-family: 'Courier New', monospace; font-size: 0.9rem; resize: vertical; outline: none; line-height: 1.6; background: var(--color-white);"
            onkeyup="updateLineCount()"
        ></textarea>
        
        <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 16px; flex-wrap: wrap; gap: 12px;">
            <span style="font-size: 0.85rem; color: #666; font-weight: 600;">
                <span id="textarea-count" style="color: var(--color-coral); font-weight: 700; font-size: 1rem;">0</span> baris dalam textarea (Available stock saja)
            </span>
            <button type="button" onclick="clearTextarea()" style="padding: 8px 16px; background: #FFB5B5; border: var(--border-width) solid var(--border-color); border-radius: 8px; font-size: 0.85rem; font-weight: 600; cursor: pointer; box-shadow: 2px 2px 0px var(--color-black); transition: all 0.2s ease;">
                🗑️ Clear All
            </button>
        </div>
    </div>

    <!-- Reserved & Sold Stocks (Readonly) -->
    <div id="readonly-section" style="margin-top: 20px; display: none;">
        <details style="background: var(--color-cream); border: var(--border-width) solid var(--border-color); border-radius: 10px; padding: 16px;">
            <summary style="cursor: pointer; font-weight: 700; font-size: 0.95rem; color: var(--color-black); user-select: none;">
                🔒 Reserved & Sold Stocks (Readonly - Tidak Bisa Diedit)
            </summary>
            <div id="readonly-list" style="margin-top: 16px; font-family: 'Courier New', monospace; font-size: 0.85rem; max-height: 200px; overflow-y: auto;">
                <!-- Will be populated via JS -->
            </div>
        </details>
    </div>
</div>

@push('scripts')
<script>
const variantId = {{ $variant->id }};
let allStocksData = [];

// Load stocks from database
async function loadStocks() {
    try {
        const response = await fetch(`/admin/stocks/variant/${variantId}?per_page=1000`, {
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        });
        
        if (!response.ok) throw new Error('Failed to load stocks');
        
        const data = await response.json();
        allStocksData = data.data;
        
        // Update summary counts
        document.getElementById('total-count').textContent = data.meta.total;
        document.getElementById('available-count').textContent = data.meta.available;
        document.getElementById('reserved-count').textContent = data.meta.reserved;
        document.getElementById('sold-count').textContent = data.meta.sold;
        
        // Populate textarea with AVAILABLE stocks only
        const availableStocks = data.data.filter(s => s.status === 'available');
        const textarea = document.getElementById('stock-textarea');
        textarea.value = availableStocks.map(stock => {
            if (stock.account_type === 'credentials') {
                const identifier = stock.email || stock.username || '';
                return `${identifier}|${stock.password || ''}`;
            } else {
                return stock.license_code || '';
            }
        }).join('\n');
        
        // Show reserved/sold stocks in readonly section
        const reservedSold = data.data.filter(s => s.status !== 'available');
        if (reservedSold.length > 0) {
            const readonlySection = document.getElementById('readonly-section');
            const readonlyList = document.getElementById('readonly-list');
            
            readonlyList.innerHTML = reservedSold.map(stock => {
                const statusColor = stock.status === 'reserved' ? '#FFC107' : '#2196F3';
                const statusBg = stock.status === 'reserved' ? '#FFF3E0' : '#E3F2FD';
                let displayText = '';
                if (stock.account_type === 'credentials') {
                    const identifier = stock.email || stock.username || 'N/A';
                    displayText = `${identifier}|${stock.password || '***'}`;
                } else {
                    displayText = stock.license_code || 'N/A';
                }
                return `<div style="padding: 12px 16px; margin-bottom: 8px; background: ${statusBg}; border: 2px solid var(--color-black); border-left: 4px solid ${statusColor}; border-radius: 8px; box-shadow: 2px 2px 0px var(--color-black);">${displayText} <span style="color: ${statusColor}; font-weight: 700; font-size: 0.75rem; text-transform: uppercase; margin-left: 8px;">[${stock.status}]</span></div>`;
            }).join('');
            
            readonlySection.style.display = 'block';
        } else {
            document.getElementById('readonly-section').style.display = 'none';
        }
        
        updateLineCount();
        
    } catch (error) {
        console.error('Error loading stocks:', error);
        alert('Failed to load stocks. Please try again.');
    }
}

// Update line count
function updateLineCount() {
    const textarea = document.getElementById('stock-textarea');
    const lines = textarea.value.split('\n').filter(line => line.trim() !== '');
    document.getElementById('textarea-count').textContent = lines.length;
}

// Clear textarea
function clearTextarea() {
    if (confirm('Yakin ingin menghapus semua isi textarea? (Ini tidak akan menghapus dari database sampai Anda klik Save)')) {
        document.getElementById('stock-textarea').value = '';
        updateLineCount();
    }
}

// Save stocks
async function saveStocks() {
    const textarea = document.getElementById('stock-textarea');
    const stockData = textarea.value;
    const saveBtn = document.getElementById('save-btn');
    
    if (stockData.trim() === '') {
        if (!confirm('Textarea kosong. Ini akan menghapus semua available stocks. Lanjutkan?')) {
            return;
        }
    }
    
    saveBtn.disabled = true;
    saveBtn.textContent = '⏳ Saving...';
    
    try {
        const response = await fetch(`/admin/stock/${variantId}/sync`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '{{ csrf_token() }}',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify({ stock_data: stockData })
        });
        
        const result = await response.json();
        
        if (result.success) {
            await loadStocks();
            let message = `✅ ${result.imported} stocks berhasil disimpan!`;
            if (result.failed > 0) {
                message += `\n⚠️ ${result.failed} baris gagal (format salah).`;
                if (result.errors.length > 0) {
                    message += `\n\nErrors:\n${result.errors.slice(0, 5).join('\n')}`;
                    if (result.errors.length > 5) {
                        message += `\n... dan ${result.errors.length - 5} errors lainnya`;
                    }
                }
            }
            alert(message);
        } else {
            throw new Error(result.error || 'Failed to save stocks');
        }
        
    } catch (error) {
        console.error('Error saving stocks:', error);
        alert('❌ Gagal menyimpan stocks. Silakan coba lagi.');
    } finally {
        saveBtn.disabled = false;
        saveBtn.textContent = '💾 Save Stocks';
    }
}

// Initialize: Load stocks on page load
document.addEventListener('DOMContentLoaded', function() {
    loadStocks();
});
</script>
@endpush

@push('styles')
<style>
/* Button hover effects */
#save-btn:hover,
button[onclick*="loadStocks"]:hover,
button[onclick*="clearTextarea"]:hover {
    transform: translate(1px, 1px);
    box-shadow: 2px 2px 0px var(--color-black) !important;
}

#save-btn:disabled {
    opacity: 0.6;
    cursor: not-allowed;
}

/* Responsive stock summary */
@media (max-width: 768px) {
    .admin-content > div > div:first-of-type > div:nth-of-type(2) {
        grid-template-columns: repeat(2, 1fr) !important;
    }
}

@media (max-width: 480px) {
    .admin-content > div > div:first-of-type > div:nth-of-type(2) {
        grid-template-columns: 1fr !important;
    }
}
</style>
@endpush
@endsection
