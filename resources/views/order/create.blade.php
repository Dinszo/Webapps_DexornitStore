@extends('layouts.app')

@section('title', 'Buat Pesanan - Dexornit Store')

@section('content')

<div style="min-height: 100vh; background: var(--color-cream); padding: 100px 0 60px;">
    <div class="container" style="max-width: 1400px;">
        
        <!-- Badge -->
        <div style="text-align: center; margin-bottom: 24px;">
            <div style="display: inline-block; background: var(--color-pastel-yellow); padding: 8px 24px; border: 3px solid var(--color-black); border-radius: 50px; font-weight: 700; font-size: 0.85rem; text-transform: uppercase; letter-spacing: 1.5px; box-shadow: 3px 3px 0px var(--color-black);">
                📋 FORM CHECKOUT / PEMESANAN
            </div>
        </div>

        <!-- Page Title -->
        <h1 style="font-family: var(--font-heading); font-size: clamp(2.5rem, 5vw, 3.5rem); font-weight: 700; text-align: center; margin-bottom: 16px; line-height: 1.1;">
            Lengkapi Data <span style="color: var(--color-coral);">Pesanan</span>
        </h1>
        <p style="text-align: center; color: #666; font-size: 1.05rem; max-width: 700px; margin: 0 auto 48px; line-height: 1.6;">
            Pilih produk yang ingin Anda beli dan tentukan paket yang sesuai dengan kebutuhan Anda.
        </p>

        <!-- Step Indicator -->
        <div class="step-container">
            <div class="step-item step-item--active">
                <div class="step-badge">1</div>
                <div class="step-content">
                    <div class="step-title">Pilih Produk</div>
                    <div class="step-subtitle">Produk digital pilihan</div>
                </div>
            </div>
            <div class="step-item">
                <div class="step-badge">2</div>
                <div class="step-content">
                    <div class="step-title">Checkout</div>
                    <div class="step-subtitle">Review pesanan</div>
                </div>
            </div>
            <div class="step-item">
                <div class="step-badge">3</div>
                <div class="step-content">
                    <div class="step-title">Pembayaran</div>
                    <div class="step-subtitle">Upload bukti bayar</div>
                </div>
            </div>
            <div class="step-item">
                <div class="step-badge">4</div>
                <div class="step-content">
                    <div class="step-title">Delivery</div>
                    <div class="step-subtitle">Produk dikirim otomatis</div>
                </div>
            </div>
        </div>


        <!-- Main Grid -->
        <div class="checkout-layout">
            
            <!-- Left: Product Selection -->
            <div class="checkout-left">
                <div class="section-card">
                    <div class="section-header">
                        <h2 class="section-title">📦 Produk yang Dipesan</h2>
                        <span class="stock-badge">STOK TERSEDIA</span>
                    </div>
                    <p class="section-subtitle">Pastikan produk, paket, dan jumlah pesanan sudah sesuai.</p>
                    <div class="divider"></div>

                    <div id="productList">
                        <!-- Products will be inserted here -->
                    </div>

                    <button type="button" class="btn-add-more" id="addProductBtn">
                        ➕ Tambah Produk Lain
                    </button>
                </div>

                <!-- Ringkasan Section -->
                <div class="section-card" style="margin-top: 24px;">
                    <h2 class="section-title">📝 Ringkasan Pesanan</h2>
                    <div class="divider"></div>
                    
                    <div class="summary-grid">
                        <div class="summary-item">
                            <label>Customer</label>
                            <input type="text" class="summary-input" value="{{ auth()->user()->name ?? 'Guest' }}" readonly>
                        </div>
                        <div class="summary-item">
                            <label>Produk</label>
                            <input type="text" class="summary-input" id="summaryProduct" value="-" readonly>
                        </div>
                        <div class="summary-item">
                            <label>Paket</label>
                            <input type="text" class="summary-input" id="summaryPackage" value="-" readonly>
                        </div>
                        <div class="summary-item">
                            <label>Jumlah</label>
                            <input type="text" class="summary-input" id="summaryQty" value="0" readonly>
                        </div>
                    </div>
                </div>
            </div>


            <!-- Right: Invoice -->
            <div class="checkout-right">
                <div class="invoice-box">
                    <div class="invoice-header">
                        <h3>Ringkasan Invoice</h3>
                        <span class="invoice-number">INV-2403</span>
                    </div>

                    <div class="invoice-body">
                        <div class="invoice-line">
                            <span>Order Code</span>
                            <strong>#DX-1025</strong>
                        </div>
                        <div class="invoice-line">
                            <span>Customer</span>
                            <strong>{{ auth()->user()->name ?? 'Guest' }}</strong>
                        </div>
                        <div class="invoice-line">
                            <span>Produk</span>
                            <strong id="invProduct">-</strong>
                        </div>
                        <div class="invoice-line">
                            <span>Paket</span>
                            <strong id="invPackage">-</strong>
                        </div>
                        <div class="invoice-line">
                            <span>Harga Satuan</span>
                            <strong id="invPrice">Rp 0</strong>
                        </div>
                        <div class="invoice-line">
                            <span>Jumlah</span>
                            <strong id="invQty">0</strong>
                        </div>

                        <div class="invoice-divider"></div>

                        <div class="invoice-total">
                            <span>Total Bayar</span>
                            <strong id="invTotal">Rp 0</strong>
                        </div>
                    </div>

                    <button type="button" class="btn-checkout" id="checkoutBtn" disabled>
                        Lanjut ke Checkout →
                    </button>
                </div>
            </div>

        </div>

    </div>
</div>

@endsection

@push('styles')
<style>
/* Step Container */
.step-container {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 16px;
    margin-bottom: 48px;
}

@media (max-width: 1024px) {
    .step-container {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 640px) {
    .step-container {
        grid-template-columns: 1fr;
    }
}

.step-item {
    background: var(--color-white);
    border: 3px solid var(--color-black);
    border-radius: 12px;
    padding: 20px;
    display: flex;
    align-items: center;
    gap: 16px;
    transition: all 0.3s;
    opacity: 0.6;
}

.step-item--completed {
    background: var(--color-pastel-blue);
    box-shadow: 3px 3px 0px var(--color-black);
    opacity: 1;
}

.step-item--active {
    background: var(--color-pastel-green);
    box-shadow: 4px 4px 0px var(--color-black);
    opacity: 1;
}

.step-badge {
    width: 48px;
    height: 48px;
    border-radius: 50%;
    background: var(--color-white);
    border: 3px solid var(--color-black);
    display: flex;
    align-items: center;
    justify-content: center;
    font-family: var(--font-heading);
    font-weight: 700;
    font-size: 1.3rem;
    flex-shrink: 0;
}

.step-item--completed .step-badge {
    background: var(--color-pastel-blue);
    color: var(--color-black);
}

.step-item--active .step-badge {
    background: var(--color-coral);
    color: var(--color-white);
}

/* Back Button */
.btn-back {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 12px 24px;
    background: var(--color-white);
    border: 3px solid var(--color-black);
    border-radius: 10px;
    font-family: var(--font-heading);
    font-weight: 600;
    font-size: 1rem;
    color: var(--color-black);
    text-decoration: none;
    transition: all 0.2s;
    box-shadow: 3px 3px 0px var(--color-black);
}

.btn-back:hover {
    background: var(--color-cream);
    transform: translate(-2px, -2px);
    box-shadow: 5px 5px 0px var(--color-black);
}

.step-content {
    flex: 1;
    min-width: 0;
}

.step-title {
    font-family: var(--font-heading);
    font-weight: 700;
    font-size: 1.05rem;
    margin-bottom: 4px;
}

.step-subtitle {
    font-size: 0.85rem;
    color: #666;
}

/* Layout */
.checkout-layout {
    display: grid;
    grid-template-columns: 1fr 450px;
    gap: 32px;
    align-items: start;
}

@media (max-width: 1200px) {
    .checkout-layout {
        grid-template-columns: 1fr;
    }
}

/* Section Card */
.section-card {
    background: var(--color-white);
    border: 3px solid var(--color-black);
    border-radius: 16px;
    padding: 32px;
    box-shadow: 6px 6px 0px var(--color-black);
}

.section-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 8px;
}

.section-title {
    font-family: var(--font-heading);
    font-size: 1.5rem;
    font-weight: 700;
    margin: 0;
}

.stock-badge {
    background: var(--color-pastel-green);
    border: 2px solid var(--color-black);
    border-radius: 20px;
    padding: 6px 16px;
    font-size: 0.75rem;
    font-weight: 700;
}

.section-subtitle {
    color: #666;
    font-size: 0.95rem;
    margin: 0 0 20px;
}

.divider {
    height: 2px;
    background: var(--color-black);
    margin: 20px 0;
}

/* Product Card */
.product-card {
    background: var(--color-cream);
    border: 3px solid var(--color-black);
    border-radius: 12px;
    padding: 24px;
    margin-bottom: 20px;
    position: relative;
}

.product-header {
    display: flex;
    gap: 20px;
    margin-bottom: 16px;
}

.product-icon {
    width: 80px;
    height: 80px;
    background: var(--color-pastel-purple);
    border: 3px solid var(--color-black);
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2.5rem;
    flex-shrink: 0;
    box-shadow: 3px 3px 0px var(--color-black);
}

.product-info {
    flex: 1;
    min-width: 0;
}

.product-name {
    font-family: var(--font-heading);
    font-size: 1.3rem;
    font-weight: 700;
    margin: 0 0 8px;
}

.product-desc {
    font-size: 0.9rem;
    color: #666;
    margin: 0;
}

.product-tags {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
    margin-bottom: 20px;
}

.tag {
    padding: 4px 12px;
    border: 2px solid var(--color-black);
    border-radius: 20px;
    font-size: 0.75rem;
    font-weight: 700;
}

.tag--blue { background: var(--color-pastel-blue); }
.tag--yellow { background: var(--color-pastel-yellow); }
.tag--pink { background: #ffe0f0; }

.product-form {
    display: grid;
    grid-template-columns: 1fr 1fr 140px;
    gap: 16px;
}

@media (max-width: 768px) {
    .product-form {
        grid-template-columns: 1fr;
    }
}

.form-field label {
    display: block;
    font-weight: 600;
    margin-bottom: 8px;
    font-size: 0.9rem;
    font-family: var(--font-heading);
}

.form-field select,
.form-field input {
    width: 100%;
    padding: 12px 14px;
    border: 3px solid var(--color-black);
    border-radius: 10px;
    font-size: 0.95rem;
    font-family: var(--font-body);
    background: var(--color-white);
    transition: all 0.2s;
}

.form-field select:focus,
.form-field input:focus {
    outline: none;
    box-shadow: 3px 3px 0px var(--color-black);
}

.form-field select:disabled,
.form-field input:disabled {
    background: #f5f5f5;
    cursor: not-allowed;
    opacity: 0.6;
}

.btn-remove {
    position: absolute;
    top: 16px;
    right: 16px;
    width: 32px;
    height: 32px;
    border-radius: 50%;
    background: #ffebee;
    color: #c62828;
    border: 2px solid var(--color-black);
    cursor: pointer;
    font-size: 18px;
    font-weight: 700;
    transition: all 0.2s;
    box-shadow: 2px 2px 0px var(--color-black);
}

.btn-remove:hover {
    background: #c62828;
    color: white;
}

.btn-add-more {
    width: 100%;
    padding: 14px;
    background: var(--color-white);
    border: 3px dashed var(--color-black);
    border-radius: 10px;
    font-family: var(--font-heading);
    font-weight: 600;
    font-size: 1rem;
    cursor: pointer;
    transition: all 0.2s;
}

.btn-add-more:hover {
    background: var(--color-pastel-blue);
    border-style: solid;
    box-shadow: 3px 3px 0px var(--color-black);
}

/* Summary */
.summary-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 20px;
}

@media (max-width: 768px) {
    .summary-grid {
        grid-template-columns: 1fr;
    }
}

.summary-item label {
    display: block;
    font-weight: 600;
    margin-bottom: 8px;
    font-size: 0.9rem;
    font-family: var(--font-heading);
}

.summary-input {
    width: 100%;
    padding: 12px 14px;
    border: 3px solid var(--color-black);
    border-radius: 10px;
    font-size: 0.95rem;
    background: #f5f5f5;
}

/* Invoice */
.invoice-box {
    background: var(--color-white);
    border: 3px solid var(--color-black);
    border-radius: 16px;
    box-shadow: 6px 6px 0px var(--color-black);
    overflow: hidden;
    position: sticky;
    top: 100px;
}

.invoice-header {
    background: var(--color-pastel-yellow);
    border-bottom: 3px solid var(--color-black);
    padding: 24px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.invoice-header h3 {
    font-family: var(--font-heading);
    font-size: 1.4rem;
    font-weight: 700;
    margin: 0;
}

.invoice-number {
    background: var(--color-white);
    border: 2px solid var(--color-black);
    border-radius: 20px;
    padding: 6px 14px;
    font-weight: 700;
    font-size: 0.85rem;
}

.invoice-body {
    padding: 24px;
}

.invoice-line {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 10px 0;
    font-size: 0.95rem;
}

.invoice-line span {
    color: #666;
}

.invoice-line strong {
    font-weight: 600;
    text-align: right;
}

.invoice-divider {
    height: 2px;
    background: var(--color-black);
    margin: 16px 0;
}

.invoice-total {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding-top: 16px;
    font-family: var(--font-heading);
    font-size: 1.1rem;
    font-weight: 700;
}

.invoice-total strong {
    font-size: 2rem;
    color: var(--color-coral);
}

.btn-checkout {
    width: 100%;
    padding: 18px;
    background: var(--color-coral);
    color: var(--color-white);
    border: none;
    border-top: 3px solid var(--color-black);
    font-family: var(--font-heading);
    font-weight: 700;
    font-size: 1.1rem;
    cursor: pointer;
    transition: all 0.2s;
}

.btn-checkout:hover:not(:disabled) {
    background: #e63d1f;
}

.btn-checkout:disabled {
    background: #ccc;
    color: #666;
    cursor: not-allowed;
    opacity: 0.6;
}
</style>
@endpush

@push('scripts')
<script>
const products = @json($products);

const urlParams = new URLSearchParams(window.location.search);
const preselectedProductId = urlParams.get('product');

if (preselectedProductId) {
    const product = products.find(p => p.id == preselectedProductId);
    if (product) {
        addProduct(product);
    }
}

function addProduct(preselected = null) {
    const itemId = Date.now();
    const productOptions = products.map(p => 
        `<option value="${p.id}" ${preselected && p.id == preselected.id ? 'selected' : ''}>${p.name}</option>`
    ).join('');

    const html = `
        <div class="product-card" data-item-id="${itemId}">
            <button type="button" class="btn-remove" onclick="removeProduct(${itemId})">×</button>
            
            <div class="product-header">
                <div class="product-icon" id="icon${itemId}">
                    ${preselected ? (preselected.emoji || '📦') : '📦'}
                </div>
                <div class="product-info">
                    <h3 class="product-name" id="name${itemId}">
                        ${preselected ? preselected.name : 'Pilih Produk'}
                    </h3>
                    <p class="product-desc" id="desc${itemId}">
                        ${preselected ? (preselected.description || 'Produk digital premium') : 'Pilih produk terlebih dahulu'}
                    </p>
                </div>
            </div>

            <div class="product-tags" id="tags${itemId}">
                <span class="tag tag--blue">AI TOOLS</span>
                <span class="tag tag--yellow">1 BULAN</span>
                <span class="tag tag--pink">DIGITAL DELIVERY</span>
            </div>

            <div class="product-form">
                <div class="form-field">
                    <label>Jumlah Pesanan</label>
                    <input type="number" id="qty${itemId}" value="1" min="1" onchange="updateAll()" disabled>
                </div>
                <div class="form-field">
                    <label>Paket Produk</label>
                    <select id="variant${itemId}" onchange="onVariantChange(${itemId})" disabled>
                        <option value="">-- Pilih Paket --</option>
                    </select>
                </div>
                <div class="form-field">
                    <label>Total Bayar</label>
                    <input type="text" id="total${itemId}" value="Rp 0" readonly style="background:#f5f5f5;">
                </div>
            </div>
        </div>
    `;

    document.getElementById('productList').insertAdjacentHTML('beforeend', html);

    if (preselected) {
        loadVariants(itemId, preselected);
    }
}

function removeProduct(itemId) {
    document.querySelector(`[data-item-id="${itemId}"]`).remove();
    updateAll();
}

function loadVariants(itemId, product) {
    const variantSelect = document.getElementById(`variant${itemId}`);
    variantSelect.innerHTML = '<option value="">-- Pilih Paket --</option>';
    
    if (product.variants && product.variants.length > 0) {
        product.variants.forEach(variant => {
            const option = document.createElement('option');
            option.value = variant.id;
            option.textContent = `${variant.variant_name} - Rp ${Number(variant.price).toLocaleString('id-ID')}`;
            option.dataset.price = variant.price;
            option.dataset.name = variant.variant_name;
            option.dataset.stock = variant.available_stock_count || 0;
            variantSelect.appendChild(option);
        });
        variantSelect.disabled = false;
    }
}

function onVariantChange(itemId) {
    const variantSelect = document.getElementById(`variant${itemId}`);
    const qtyInput = document.getElementById(`qty${itemId}`);
    
    if (variantSelect.value) {
        const option = variantSelect.options[variantSelect.selectedIndex];
        const stock = parseInt(option.dataset.stock);
        qtyInput.disabled = false;
        qtyInput.max = stock;
    } else {
        qtyInput.disabled = true;
    }
    
    updateAll();
}

function updateAll() {
    const firstCard = document.querySelector('.product-card');
    if (!firstCard) {
        document.getElementById('checkoutBtn').disabled = true;
        return;
    }

    const itemId = firstCard.dataset.itemId;
    const variantSelect = document.getElementById(`variant${itemId}`);
    const qtyInput = document.getElementById(`qty${itemId}`);

    if (!variantSelect || !variantSelect.value) {
        document.getElementById('checkoutBtn').disabled = true;
        return;
    }

    const option = variantSelect.options[variantSelect.selectedIndex];
    const price = parseFloat(option.dataset.price || 0);
    const qty = parseInt(qtyInput.value || 1);
    const total = price * qty;

    // Update product total
    document.getElementById(`total${itemId}`).value = `Rp ${total.toLocaleString('id-ID')}`;

    // Update summary
    const productName = document.getElementById(`name${itemId}`).textContent;
    document.getElementById('summaryProduct').value = productName;
    document.getElementById('summaryPackage').value = option.dataset.name;
    document.getElementById('summaryQty').value = qty;

    // Update invoice
    document.getElementById('invProduct').textContent = productName;
    document.getElementById('invPackage').textContent = option.dataset.name;
    document.getElementById('invPrice').textContent = `Rp ${price.toLocaleString('id-ID')}`;
    document.getElementById('invQty').textContent = qty;
    document.getElementById('invTotal').textContent = `Rp ${total.toLocaleString('id-ID')}`;

    document.getElementById('checkoutBtn').disabled = false;
}

// Add product button
document.getElementById('addProductBtn').addEventListener('click', () => {
    addProduct();
});

// Checkout button
document.getElementById('checkoutBtn').addEventListener('click', () => {
    const productCards = document.querySelectorAll('.product-card');
    
    if (productCards.length === 0) {
        alert('Silakan pilih produk terlebih dahulu!');
        return;
    }
    
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = '{{ route('order.checkout') }}';
    
    const csrfInput = document.createElement('input');
    csrfInput.type = 'hidden';
    csrfInput.name = '_token';
    csrfInput.value = '{{ csrf_token() }}';
    form.appendChild(csrfInput);
    
    let hasValidItem = false;
    
    productCards.forEach((card, index) => {
        const itemId = card.dataset.itemId;
        const variantSelect = document.getElementById(`variant${itemId}`);
        const qtyInput = document.getElementById(`qty${itemId}`);
        
        if (variantSelect && variantSelect.value && qtyInput && qtyInput.value) {
            const variantInput = document.createElement('input');
            variantInput.type = 'hidden';
            variantInput.name = `items[${index}][variant_id]`;
            variantInput.value = variantSelect.value;
            form.appendChild(variantInput);
            
            const qtyInputHidden = document.createElement('input');
            qtyInputHidden.type = 'hidden';
            qtyInputHidden.name = `items[${index}][quantity]`;
            qtyInputHidden.value = qtyInput.value;
            form.appendChild(qtyInputHidden);
            
            hasValidItem = true;
        }
    });
    
    if (!hasValidItem) {
        alert('Silakan pilih paket dan jumlah pesanan terlebih dahulu!');
        return;
    }
    
    document.body.appendChild(form);
    form.submit();
});

// Initialize
if (!preselectedProductId) {
    addProduct();
}
</script>
@endpush
