@extends('layouts.app')

@section('title', 'Buat Pesanan - Dexornit Store')

@section('content')

<div class="order-page">
    <div class="container order-container">

        <div class="order-badge">
            📋 FORM CHECKOUT / PEMESANAN
        </div>

        <h1 class="order-title">
            Lengkapi Data <span>Pesanan</span>
        </h1>

        <p class="order-subtitle">
            Pilih produk digital, tentukan varian, lalu lanjutkan ke checkout.
        </p>

        @if(session('error'))
            <div class="order-alert order-alert--error">
                ❌ {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="order-alert order-alert--error">
                <strong>Data pesanan belum valid:</strong>
                <ul style="margin: 8px 0 0; padding-left: 20px;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="step-container">
            <div class="step-item step-item--active">
                <div class="step-badge">1</div>
                <div>
                    <div class="step-title">Pilih Produk</div>
                    <div class="step-subtitle">Produk, varian, qty</div>
                </div>
            </div>

            <div class="step-item">
                <div class="step-badge">2</div>
                <div>
                    <div class="step-title">Checkout</div>
                    <div class="step-subtitle">Review pesanan</div>
                </div>
            </div>

            <div class="step-item">
                <div class="step-badge">3</div>
                <div>
                    <div class="step-title">Pembayaran</div>
                    <div class="step-subtitle">QRIS dummy</div>
                </div>
            </div>

            <div class="step-item">
                <div class="step-badge">4</div>
                <div>
                    <div class="step-title">Selesai</div>
                    <div class="step-subtitle">Produk dikirim</div>
                </div>
            </div>
        </div>

        <form method="POST" action="{{ route('customer.orders.checkout') }}" id="orderForm">
            @csrf

            <div class="order-layout">
                <div class="order-main">
                    <div class="order-card">
                        <div class="order-card__header">
                            <div>
                                <h2>🛒 Pilih Produk</h2>
                                <p>Tambahkan satu atau beberapa produk digital ke pesanan.</p>
                            </div>

                            <button type="button" class="btn-add" id="addItemBtn">
                                + Tambah Item
                            </button>
                        </div>

                        <div id="orderItems" class="order-items"></div>
                    </div>
                </div>

                <aside class="order-sidebar">
                    <div class="summary-card">
                        <div class="summary-header">
                            <h3>Ringkasan</h3>
                            <span id="summaryCount">0 item</span>
                        </div>

                        <div id="summaryItems" class="summary-items">
                            <div class="summary-empty">
                                Belum ada produk dipilih.
                            </div>
                        </div>

                        <div class="summary-total">
                            <span>Total</span>
                            <strong id="summaryTotal">Rp 0</strong>
                        </div>

                        <button type="submit" class="btn-checkout" id="checkoutBtn" disabled>
                            <span>Lanjut Checkout</span>
                            <span>→</span>
                        </button>

                        <a href="{{ route('home') }}" class="btn-cancel">
                            Batal
                        </a>
                    </div>
                </aside>
            </div>
        </form>
    </div>
</div>

@endsection

@push('styles')
<style>
    .order-page {
        min-height: 100vh;
        background: var(--color-cream);
        padding: 100px 0 70px;
    }

    .order-container {
        max-width: 1400px;
    }

    .order-badge {
        width: fit-content;
        margin: 0 auto 24px;
        background: var(--color-pastel-yellow);
        padding: 8px 24px;
        border: 3px solid var(--color-black);
        border-radius: 999px;
        font-weight: 800;
        font-size: .85rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        box-shadow: 3px 3px 0 var(--color-black);
    }

    .order-title {
        font-family: var(--font-heading);
        font-size: clamp(2.4rem, 5vw, 3.5rem);
        font-weight: 800;
        text-align: center;
        margin-bottom: 12px;
        line-height: 1.1;
    }

    .order-title span {
        color: var(--color-coral);
    }

    .order-subtitle {
        text-align: center;
        color: #666;
        max-width: 720px;
        margin: 0 auto 34px;
        font-size: 1rem;
    }

    .order-alert {
        max-width: 900px;
        margin: 0 auto 24px;
        padding: 16px 20px;
        border: 3px solid black;
        border-radius: 12px;
        box-shadow: 3px 3px 0 black;
        font-weight: 600;
    }

    .order-alert--error {
        background: #FFB5B5;
        color: #9f1d1d;
    }

    .step-container {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 16px;
        margin-bottom: 36px;
    }

    .step-item {
        background: white;
        border: 3px solid black;
        border-radius: 12px;
        padding: 18px;
        display: flex;
        align-items: center;
        gap: 14px;
        opacity: .55;
    }

    .step-item--active {
        background: var(--color-pastel-green);
        opacity: 1;
        box-shadow: 4px 4px 0 black;
    }

    .step-badge {
        width: 44px;
        height: 44px;
        border: 3px solid black;
        border-radius: 50%;
        display: grid;
        place-items: center;
        background: white;
        font-family: var(--font-heading);
        font-weight: 800;
        font-size: 1.2rem;
        flex-shrink: 0;
    }

    .step-title {
        font-family: var(--font-heading);
        font-weight: 800;
    }

    .step-subtitle {
        color: #666;
        font-size: .83rem;
        margin-top: 2px;
    }

    .order-layout {
        display: grid;
        grid-template-columns: 1fr 390px;
        gap: 28px;
        align-items: start;
    }

    .order-card,
    .summary-card {
        background: white;
        border: 3px solid black;
        border-radius: 14px;
        box-shadow: 5px 5px 0 black;
    }

    .order-card {
        padding: 28px;
    }

    .order-card__header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 16px;
        margin-bottom: 22px;
    }

    .order-card__header h2,
    .summary-header h3 {
        font-family: var(--font-heading);
        font-size: 1.35rem;
        font-weight: 800;
        margin: 0;
    }

    .order-card__header p {
        color: #666;
        margin: 6px 0 0;
    }

    .btn-add {
        padding: 11px 18px;
        background: var(--color-pastel-blue);
        border: 3px solid black;
        border-radius: 10px;
        box-shadow: 3px 3px 0 black;
        font-family: var(--font-heading);
        font-weight: 800;
        cursor: pointer;
        white-space: nowrap;
    }

    .btn-add:hover,
    .btn-checkout:hover,
    .btn-cancel:hover,
    .btn-remove:hover {
        transform: translate(2px, 2px);
        box-shadow: 2px 2px 0 black;
    }

    .order-items {
        display: grid;
        gap: 18px;
    }

    .order-item {
        background: var(--color-cream);
        border: 3px solid black;
        border-radius: 12px;
        padding: 18px;
        box-shadow: 3px 3px 0 black;
    }

    .order-item__top {
        display: flex;
        justify-content: space-between;
        gap: 14px;
        align-items: center;
        margin-bottom: 16px;
    }

    .order-item__title {
        font-family: var(--font-heading);
        font-weight: 800;
        font-size: 1.05rem;
    }

    .btn-remove {
        padding: 8px 12px;
        background: #FFB5B5;
        border: 2px solid black;
        border-radius: 8px;
        font-weight: 800;
        cursor: pointer;
        box-shadow: 2px 2px 0 black;
    }

    .form-grid {
        display: grid;
        grid-template-columns: 1.2fr 1.2fr .6fr;
        gap: 14px;
    }

    .form-group label {
        display: block;
        font-weight: 800;
        margin-bottom: 7px;
        font-size: .88rem;
    }

    .form-input {
        width: 100%;
        padding: 12px 14px;
        border: 3px solid black;
        border-radius: 10px;
        background: white;
        font: inherit;
        box-shadow: 2px 2px 0 black;
    }

    .form-input:focus {
        outline: none;
        transform: translate(1px, 1px);
        box-shadow: 1px 1px 0 black;
    }

    .stock-note {
        margin-top: 10px;
        font-size: .84rem;
        color: #666;
    }

    .stock-note strong {
        color: var(--color-coral);
    }

    .summary-card {
        position: sticky;
        top: 100px;
        overflow: hidden;
    }

    .summary-header {
        padding: 22px;
        border-bottom: 3px solid black;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .summary-header span {
        background: var(--color-pastel-yellow);
        border: 2px solid black;
        border-radius: 999px;
        padding: 5px 12px;
        font-weight: 800;
        font-size: .82rem;
    }

    .summary-items {
        padding: 20px 22px;
        min-height: 120px;
    }

    .summary-empty {
        color: #777;
        font-size: .9rem;
        text-align: center;
        padding: 24px 0;
    }

    .summary-row {
        padding: 12px 0;
        border-bottom: 1px solid #eee;
    }

    .summary-row:last-child {
        border-bottom: 0;
    }

    .summary-name {
        font-weight: 800;
        font-size: .92rem;
        margin-bottom: 4px;
    }

    .summary-meta {
        display: flex;
        justify-content: space-between;
        gap: 10px;
        color: #666;
        font-size: .83rem;
    }

    .summary-total {
        padding: 20px 22px;
        border-top: 3px solid black;
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-family: var(--font-heading);
        font-size: 1.15rem;
        font-weight: 800;
    }

    .summary-total strong {
        color: var(--color-coral);
        font-size: 1.35rem;
    }

    .btn-checkout {
        width: calc(100% - 44px);
        margin: 0 22px 14px;
        padding: 16px;
        background: var(--color-coral);
        color: white;
        border: 3px solid black;
        border-radius: 10px;
        box-shadow: 4px 4px 0 black;
        font-family: var(--font-heading);
        font-weight: 800;
        font-size: 1.05rem;
        cursor: pointer;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .btn-checkout:disabled {
        background: #ccc;
        color: #777;
        cursor: not-allowed;
        opacity: .75;
    }

    .btn-cancel {
        display: flex;
        justify-content: center;
        width: calc(100% - 44px);
        margin: 0 22px 22px;
        padding: 14px;
        background: white;
        color: black;
        border: 3px solid black;
        border-radius: 10px;
        box-shadow: 4px 4px 0 black;
        text-decoration: none;
        font-family: var(--font-heading);
        font-weight: 800;
    }

    @media (max-width: 1024px) {
        .step-container {
            grid-template-columns: repeat(2, 1fr);
        }

        .order-layout {
            grid-template-columns: 1fr;
        }

        .summary-card {
            position: static;
        }
    }

    @media (max-width: 720px) {
        .step-container,
        .form-grid {
            grid-template-columns: 1fr;
        }

        .order-card__header {
            flex-direction: column;
        }

        .btn-add {
            width: 100%;
        }
    }
</style>
@endpush

@push('scripts')
<script>
    const products = @json($products);
    const selectedProductId = @json($selectedProductId);
    const orderItemsContainer = document.getElementById('orderItems');
    const summaryItems = document.getElementById('summaryItems');
    const summaryTotal = document.getElementById('summaryTotal');
    const summaryCount = document.getElementById('summaryCount');
    const checkoutBtn = document.getElementById('checkoutBtn');

    let itemCounter = 0;

    function formatRupiah(value) {
        return 'Rp ' + Number(value || 0).toLocaleString('id-ID');
    }

    function addOrderItem(productId = null) {
        itemCounter++;

        const itemId = itemCounter;

        const item = document.createElement('div');
        item.className = 'order-item';
        item.dataset.itemId = itemId;

        item.innerHTML = `
            <div class="order-item__top">
                <div class="order-item__title">Item Pesanan #${itemId}</div>
                <button type="button" class="btn-remove" onclick="removeOrderItem(${itemId})">Hapus</button>
            </div>

            <div class="form-grid">
                <div class="form-group">
                    <label>Produk</label>
                    <select class="form-input product-select" data-item-id="${itemId}" onchange="onProductChange(${itemId})">
                        <option value="">Pilih Produk</option>
                        ${products.map(product => `
                            <option value="${product.id}">
                                ${product.emoji ?? '🎁'} ${product.name}
                            </option>
                        `).join('')}
                    </select>
                </div>

                <div class="form-group">
                    <label>Varian</label>
                    <select class="form-input variant-select" data-item-id="${itemId}" name="items[${itemId}][variant_id]" onchange="onVariantChange(${itemId})" disabled>
                        <option value="">Pilih Varian</option>
                    </select>
                    <div class="stock-note" id="stockNote-${itemId}">Pilih produk terlebih dahulu.</div>
                </div>

                <div class="form-group">
                    <label>Qty</label>
                    <input type="number" class="form-input quantity-input" data-item-id="${itemId}" name="items[${itemId}][quantity]" value="1" min="1" onchange="updateSummary()" oninput="updateSummary()">
                </div>
            </div>
        `;

        orderItemsContainer.appendChild(item);

        if (productId) {
            const select = item.querySelector('.product-select');
            select.value = productId;
            onProductChange(itemId);

            const product = products.find(product => Number(product.id) === Number(productId));
            const firstVariant = product?.variants?.find(variant => Number(variant.available_stock_count || 0) > 0);

            if (firstVariant) {
                const variantSelect = item.querySelector('.variant-select');
                variantSelect.value = firstVariant.id;
                onVariantChange(itemId);
            }
        }

        updateSummary();
        return itemId;
    }

    function removeOrderItem(itemId) {
        const item = document.querySelector(`.order-item[data-item-id="${itemId}"]`);
        if (item) {
            item.remove();
        }

        if (document.querySelectorAll('.order-item').length === 0) {
            addOrderItem();
        }

        updateSummary();
    }

    function onProductChange(itemId) {
        const productSelect = document.querySelector(`.product-select[data-item-id="${itemId}"]`);
        const variantSelect = document.querySelector(`.variant-select[data-item-id="${itemId}"]`);
        const stockNote = document.getElementById(`stockNote-${itemId}`);

        const product = products.find(product => Number(product.id) === Number(productSelect.value));

        variantSelect.innerHTML = '<option value="">Pilih Varian</option>';
        variantSelect.disabled = true;

        if (!product) {
            stockNote.textContent = 'Pilih produk terlebih dahulu.';
            updateSummary();
            return;
        }

        product.variants.forEach(variant => {
            const stock = Number(variant.available_stock_count || 0);
            const option = document.createElement('option');
            option.value = variant.id;
            option.disabled = stock <= 0;
            option.textContent = `${variant.variant_name} - ${formatRupiah(variant.price)} - Stok ${stock}`;
            variantSelect.appendChild(option);
        });

        variantSelect.disabled = false;
        stockNote.textContent = 'Pilih varian produk.';
        updateSummary();
    }

    function onVariantChange(itemId) {
        const variantSelect = document.querySelector(`.variant-select[data-item-id="${itemId}"]`);
        const quantityInput = document.querySelector(`.quantity-input[data-item-id="${itemId}"]`);
        const stockNote = document.getElementById(`stockNote-${itemId}`);

        const selectedVariant = findVariant(variantSelect.value);

        if (!selectedVariant) {
            stockNote.textContent = 'Pilih varian produk.';
            updateSummary();
            return;
        }

        const stock = Number(selectedVariant.available_stock_count || 0);

        quantityInput.max = stock;
        if (Number(quantityInput.value) > stock) {
            quantityInput.value = stock;
        }

        stockNote.innerHTML = `Stok tersedia: <strong>${stock}</strong>`;
        updateSummary();
    }

    function findVariant(variantId) {
        for (const product of products) {
            const variant = product.variants.find(variant => Number(variant.id) === Number(variantId));
            if (variant) {
                return {
                    ...variant,
                    product_name: product.name,
                    product_emoji: product.emoji ?? '🎁',
                };
            }
        }

        return null;
    }

    function updateSummary() {
        let total = 0;
        let totalQty = 0;
        let html = '';
        let validItems = 0;

        document.querySelectorAll('.order-item').forEach(item => {
            const itemId = item.dataset.itemId;
            const variantSelect = document.querySelector(`.variant-select[data-item-id="${itemId}"]`);
            const quantityInput = document.querySelector(`.quantity-input[data-item-id="${itemId}"]`);

            const variant = findVariant(variantSelect.value);
            let quantity = Number(quantityInput.value || 0);

            if (!variant || quantity <= 0) {
                return;
            }

            const stock = Number(variant.available_stock_count || 0);

            if (quantity > stock) {
                quantity = stock;
                quantityInput.value = stock;
            }

            if (quantity <= 0) {
                return;
            }

            const subtotal = Number(variant.price) * quantity;

            total += subtotal;
            totalQty += quantity;
            validItems++;

            html += `
                <div class="summary-row">
                    <div class="summary-name">${variant.product_emoji} ${variant.product_name}</div>
                    <div class="summary-meta">
                        <span>${variant.variant_name} × ${quantity}</span>
                        <strong>${formatRupiah(subtotal)}</strong>
                    </div>
                </div>
            `;
        });

        if (!html) {
            html = `<div class="summary-empty">Belum ada produk dipilih.</div>`;
        }

        summaryItems.innerHTML = html;
        summaryTotal.textContent = formatRupiah(total);
        summaryCount.textContent = `${totalQty} item`;
        checkoutBtn.disabled = validItems === 0;
    }

    document.getElementById('addItemBtn').addEventListener('click', () => addOrderItem());

    if (selectedProductId) {
        addOrderItem(selectedProductId);
    } else {
        addOrderItem();
    }
</script>
@endpush