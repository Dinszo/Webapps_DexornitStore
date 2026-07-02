@extends('admin.layouts.admin')

@section('title', 'Manage Stock')
@section('page-title', 'Stock Management')

@section('content')

{{-- Header with Back Button --}}
<div style="margin-bottom: 24px;">
    <a href="{{ route('admin.products.index') }}" style="display:inline-flex; align-items:center; gap:8px; padding:8px 16px; background:var(--color-white); border:2px solid var(--border-color); border-radius:8px; text-decoration:none; color:var(--color-black); font-weight:600; font-size:0.9rem; box-shadow:2px 2px 0 var(--color-black); transition:all .2s;">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/>
        </svg>
        Back to Products
    </a>
</div>

{{-- Product & Variant Info --}}
<div style="background:var(--color-white); border:var(--border-width) solid var(--border-color); border-radius:14px; padding:24px; margin-bottom:24px; box-shadow:var(--shadow-brutal);">
    <div style="display:flex; align-items:center; gap:16px; flex-wrap:wrap;">
        <div style="flex:1; min-width:200px;">
            <h2 style="font-family:var(--font-heading); font-size:1.5rem; font-weight:700; margin-bottom:8px;">
                📦 {{ $variant->product->name }} - {{ $variant->name }}
            </h2>
            <p style="color:#666; font-size:0.95rem;">
                <strong>Price:</strong> Rp {{ number_format($variant->price, 0, ',', '.') }}
            </p>
        </div>
    </div>
</div>

{{-- Alpine.js Stock Manager Component --}}
<div x-data="stockManager({{ $variant->id }})" x-init="init()">
    
    {{-- Stock Overview Widget --}}
    <div class="dash-stats" style="margin-bottom:24px;">
        <div class="stat-card">
            <div class="stat-card__bar" style="background:var(--color-pastel-blue);"></div>
            <div class="stat-card__head">
                <div class="stat-card__icon" style="background:var(--color-pastel-blue);">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/></svg>
                </div>
            </div>
            <div class="stat-card__value" x-text="meta.total || 0"></div>
            <div class="stat-card__label">Total Stock</div>
        </div>
        
        <div class="stat-card">
            <div class="stat-card__bar" style="background:var(--color-pastel-green);"></div>
            <div class="stat-card__head">
                <div class="stat-card__icon" style="background:var(--color-pastel-green);">
                    <span style="font-size:1.2rem;">✓</span>
                </div>
            </div>
            <div class="stat-card__value" style="color:var(--color-pastel-green);" x-text="meta.available || 0"></div>
            <div class="stat-card__label">Available</div>
        </div>
        
        <div class="stat-card">
            <div class="stat-card__bar" style="background:var(--color-pastel-yellow);"></div>
            <div class="stat-card__head">
                <div class="stat-card__icon" style="background:var(--color-pastel-yellow);">
                    <span style="font-size:1.2rem;">⏳</span>
                </div>
            </div>
            <div class="stat-card__value" style="color:#FFA726;" x-text="meta.reserved || 0"></div>
            <div class="stat-card__label">Reserved</div>
        </div>
        
        <div class="stat-card">
            <div class="stat-card__bar" style="background:#FFB5B5;"></div>
            <div class="stat-card__head">
                <div class="stat-card__icon" style="background:#FFB5B5;">
                    <span style="font-size:1.2rem;">✕</span>
                </div>
            </div>
            <div class="stat-card__value" style="color:#f44336;" x-text="meta.sold || 0"></div>
            <div class="stat-card__label">Sold</div>
        </div>
    </div>

    {{-- Search and Filter Section --}}
    <div style="background:var(--color-white); border:var(--border-width) solid var(--border-color); border-radius:14px; padding:20px; margin-bottom:24px; box-shadow:var(--shadow-brutal);">
        <div style="display:flex; gap:12px; flex-wrap:wrap; align-items:center; margin-bottom:16px;">
            <div style="flex:1; min-width:200px;">
                <input 
                    type="text" 
                    x-model="search" 
                    @input.debounce.500ms="loadStocks()" 
                    placeholder="🔍 Search email, username, or license..." 
                    style="width:100%; padding:12px 16px; border:2px solid var(--border-color); border-radius:8px; font-size:0.9rem;"
                >
            </div>
            <div>
                <select x-model="status" @change="loadStocks()" style="padding:12px 16px; border:2px solid var(--border-color); border-radius:8px; font-size:0.9rem; background:white; cursor:pointer;">
                    <option value="">All Status</option>
                    <option value="available">Available</option>
                    <option value="reserved">Reserved</option>
                    <option value="sold">Sold</option>
                </select>
            </div>
            <button @click="openAddModal()" class="admin-header__btn" style="white-space:nowrap;">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/>
                </svg>
                Add New
            </button>
        </div>
        
        {{-- Clear filters if active --}}
        <div x-show="search || status" style="display:none;">
            <button @click="search = ''; status = ''; loadStocks();" style="padding:6px 12px; background:white; border:2px solid var(--border-color); border-radius:6px; font-size:0.85rem; font-weight:600; cursor:pointer;">
                Clear Filters
            </button>
            <span x-text="'Showing ' + stocks.length + ' results'" style="margin-left:12px; color:#666; font-size:0.85rem;"></span>
        </div>
    </div>

    {{-- Stock Table --}}
    <div style="background:var(--color-white); border:var(--border-width) solid var(--border-color); border-radius:14px; padding:24px; margin-bottom:24px; box-shadow:var(--shadow-brutal);">
        <h3 style="font-family:var(--font-heading); font-size:1.2rem; font-weight:700; margin-bottom:20px;">Stock Items</h3>
        
        {{-- Loading State --}}
        <div x-show="loading" style="text-align:center; padding:40px;">
            <div style="font-size:2rem; margin-bottom:12px;">⏳</div>
            <p style="color:#666;">Loading stocks...</p>
        </div>
        
        {{-- Empty State --}}
        <div x-show="!loading && stocks.length === 0" style="text-align:center; padding:40px; display:none;">
            <div style="font-size:3rem; margin-bottom:16px;">📦</div>
            <p style="font-size:1.1rem; margin-bottom:8px; font-weight:600;">No stocks found</p>
            <p style="font-size:0.9rem; color:#666;">Add your first stock or adjust your filters.</p>
        </div>
        
        {{-- Desktop Table --}}
        <div x-show="!loading && stocks.length > 0" class="dash-table-wrap" style="display:none;">
            <table class="dash-table">
                <thead>
                    <tr>
                        <th style="width:50px;">#</th>
                        <th>Type</th>
                        <th>Email/Username</th>
                        <th>Password/License</th>
                        <th>Status</th>
                        <th>Added</th>
                        <th style="text-align:right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <template x-for="(stock, index) in stocks" :key="stock.id">
                        <tr>
                            <td x-text="index + 1"></td>
                            <td>
                                <span class="badge" :class="stock.account_type === 'credentials' ? 'badge--blue' : 'badge--green'" x-text="stock.account_type"></span>
                            </td>
                            <td>
                                <span x-text="stock.email || stock.username || '-'" style="font-family:monospace; font-size:0.85rem;"></span>
                            </td>
                            <td>
                                <span x-text="stock.password || stock.license_code || '-'" style="font-family:monospace; font-size:0.85rem;"></span>
                            </td>
                            <td>
                                <span class="badge" 
                                    :class="{
                                        'badge--green': stock.status === 'available',
                                        'badge--orange': stock.status === 'reserved',
                                        'badge--red': stock.status === 'sold'
                                    }">
                                    <span class="dot" 
                                        :class="{
                                            'dot--green': stock.status === 'available',
                                            'dot--orange': stock.status === 'reserved',
                                            'dot--red': stock.status === 'sold'
                                        }"></span>
                                    <span x-text="stock.status"></span>
                                </span>
                            </td>
                            <td>
                                <div style="font-size:0.85rem;" x-text="formatDate(stock.created_at)"></div>
                            </td>
                            <td style="text-align:right;">
                                <div style="display:flex; gap:6px; justify-content:flex-end;">
                                    <button 
                                        x-show="stock.status === 'available'" 
                                        @click="openEditModal(stock)" 
                                        class="dash-edit-btn" 
                                        style="background:var(--color-pastel-blue);">
                                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
                                        </svg>
                                        Edit
                                    </button>
                                    <button 
                                        x-show="stock.status !== 'sold'" 
                                        @click="deleteStock(stock.id)" 
                                        class="dash-edit-btn" 
                                        style="background:#FFB5B5;">
                                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/>
                                        </svg>
                                        Delete
                                    </button>
                                </div>
                            </td>
                        </tr>
                    </template>
                </tbody>
            </table>
        </div>
        
        {{-- Mobile Cards --}}
        <div x-show="!loading && stocks.length > 0" class="dash-order-cards" style="display:none;">
            <template x-for="(stock, index) in stocks" :key="stock.id">
                <div class="order-card-m">
                    <div class="order-card-m__top">
                        <div>
                            <div style="font-weight:700; font-size:0.9rem;">
                                <span class="badge" :class="stock.account_type === 'credentials' ? 'badge--blue' : 'badge--green'" x-text="stock.account_type"></span>
                            </div>
                            <div class="text-muted" style="font-size:0.75rem; margin-top:4px;" x-text="stock.email || stock.username || 'N/A'"></div>
                        </div>
                        <span class="badge" 
                            :class="{
                                'badge--green': stock.status === 'available',
                                'badge--orange': stock.status === 'reserved',
                                'badge--red': stock.status === 'sold'
                            }">
                            <span class="dot" 
                                :class="{
                                    'dot--green': stock.status === 'available',
                                    'dot--orange': stock.status === 'reserved',
                                    'dot--red': stock.status === 'sold'
                                }"></span>
                            <span x-text="stock.status"></span>
                        </span>
                    </div>
                    <div class="order-card-m__meta">
                        <div>
                            <span class="text-muted" style="font-size:0.75rem;">Password/License</span>
                            <div style="font-size:0.85rem; font-family:monospace;" x-text="stock.password || stock.license_code || 'N/A'"></div>
                        </div>
                        <div>
                            <span class="text-muted" style="font-size:0.75rem;">Added</span>
                            <div style="font-size:0.85rem;" x-text="formatDate(stock.created_at)"></div>
                        </div>
                    </div>
                    <div style="display:flex; gap:8px; margin-top:12px;">
                        <button 
                            x-show="stock.status === 'available'" 
                            @click="openEditModal(stock)" 
                            style="flex:1; padding:8px; background:var(--color-pastel-blue); border:2px solid var(--border-color); border-radius:6px; font-size:0.85rem; font-weight:600; cursor:pointer;">
                            Edit
                        </button>
                        <button 
                            x-show="stock.status !== 'sold'" 
                            @click="deleteStock(stock.id)" 
                            style="flex:1; padding:8px; background:#FFB5B5; border:2px solid var(--border-color); border-radius:6px; font-size:0.85rem; font-weight:600; cursor:pointer;">
                            Delete
                        </button>
                    </div>
                </div>
            </template>
        </div>
    </div>

    {{-- Bulk Import Section --}}
    <div style="background:var(--color-white); border:var(--border-width) solid var(--border-color); border-radius:14px; padding:24px; box-shadow:var(--shadow-brutal);">
        <h3 style="font-family:var(--font-heading); font-size:1.2rem; font-weight:700; margin-bottom:20px;">📥 Bulk Import</h3>
        
        <div style="margin-bottom:20px;">
            <label style="display:block; font-weight:600; margin-bottom:8px;">Account Type:</label>
            <div style="display:flex; gap:20px;">
                <label style="display:flex; align-items:center; gap:8px; cursor:pointer;">
                    <input type="radio" x-model="bulkType" value="credentials" name="bulkType" style="width:18px; height:18px; cursor:pointer;">
                    <span style="font-weight:500;">Credentials (email|password)</span>
                </label>
                <label style="display:flex; align-items:center; gap:8px; cursor:pointer;">
                    <input type="radio" x-model="bulkType" value="license" name="bulkType" style="width:18px; height:18px; cursor:pointer;">
                    <span style="font-weight:500;">License Codes</span>
                </label>
            </div>
        </div>
        
        <div style="margin-bottom:16px;">
            <label style="display:block; font-weight:600; margin-bottom:8px;">
                Paste stocks (one per line):
            </label>
            <textarea 
                x-model="bulkData" 
                placeholder="user1@email.com|password123&#10;user2@email.com|password456&#10;..." 
                rows="8" 
                style="width:100%; padding:12px; border:2px solid var(--border-color); border-radius:8px; font-family:monospace; font-size:0.85rem; resize:vertical;"></textarea>
            <p style="font-size:0.8rem; color:#666; margin-top:8px;">
                <strong>Format:</strong> 
                <span x-show="bulkType === 'credentials'">email|password or username|password</span>
                <span x-show="bulkType === 'license'">license_code</span>
            </p>
        </div>
        
        <div style="display:flex; gap:12px; flex-wrap:wrap;">
            <button @click="parsePreview()" :disabled="!bulkData || !bulkType" class="admin-header__btn admin-header__btn--secondary">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>
                </svg>
                Parse & Preview
            </button>
            <button @click="bulkImport()" :disabled="!bulkData || !bulkType || preview.length === 0" class="admin-header__btn">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/>
                </svg>
                Import All (<span x-text="preview.filter(p => p.status === 'valid').length"></span>)
            </button>
        </div>
        
        {{-- Preview Table --}}
        <div x-show="preview.length > 0" style="margin-top:24px; display:none;">
            <h4 style="font-weight:700; margin-bottom:12px;">Preview (<span x-text="preview.filter(p => p.status === 'valid').length"></span> valid, <span x-text="preview.filter(p => p.status === 'invalid').length"></span> invalid)</h4>
            <div style="max-height:300px; overflow-y:auto; border:2px solid var(--border-color); border-radius:8px;">
                <table class="dash-table" style="margin:0;">
                    <thead style="position:sticky; top:0; background:white;">
                        <tr>
                            <th style="width:50px;">Line</th>
                            <th>Status</th>
                            <th>Email/Username</th>
                            <th>Password/License</th>
                        </tr>
                    </thead>
                    <tbody>
                        <template x-for="item in preview" :key="item.line">
                            <tr :style="item.status === 'invalid' ? 'background:#ffe0e0;' : ''">
                                <td x-text="item.line"></td>
                                <td>
                                    <span class="badge" :class="item.status === 'valid' ? 'badge--green' : 'badge--red'" x-text="item.status"></span>
                                </td>
                                <td x-text="item.data ? (item.data.email || item.data.username || '-') : item.error"></td>
                                <td x-text="item.data ? (item.data.password || item.data.license_code || '-') : '-'"></td>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Add/Edit Modal --}}
    <div x-show="modalOpen" x-cloak @click.self="closeModal()" style="position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); z-index:10000; display:flex; align-items:center; justify-content:center; padding:20px;">
        <div @click.stop style="background:white; border:var(--border-width) solid var(--border-color); border-radius:14px; box-shadow:var(--shadow-brutal-lg); max-width:600px; width:100%; max-height:90vh; overflow-y:auto; padding:32px;">
            <h3 style="font-family:var(--font-heading); font-size:1.4rem; font-weight:700; margin-bottom:24px;" x-text="editMode ? 'Edit Stock' : 'Add New Stock'"></h3>
            
            <form @submit.prevent="saveStock()">
                {{-- Account Type --}}
                <div style="margin-bottom:20px;">
                    <label style="display:block; font-weight:600; margin-bottom:8px;">Account Type:</label>
                    <div style="display:flex; gap:20px;">
                        <label style="display:flex; align-items:center; gap:8px; cursor:pointer;">
                            <input type="radio" x-model="form.account_type" value="credentials" name="accountType" style="width:18px; height:18px; cursor:pointer;" :disabled="editMode">
                            <span style="font-weight:500;">Credentials</span>
                        </label>
                        <label style="display:flex; align-items:center; gap:8px; cursor:pointer;">
                            <input type="radio" x-model="form.account_type" value="license" name="accountType" style="width:18px; height:18px; cursor:pointer;" :disabled="editMode">
                            <span style="font-weight:500;">License</span>
                        </label>
                    </div>
                </div>
                
                {{-- Credentials Fields --}}
                <template x-if="form.account_type === 'credentials'">
                    <div>
                        <div style="margin-bottom:16px;">
                            <label style="display:block; font-weight:600; margin-bottom:8px;">Email:</label>
                            <input type="email" x-model="form.email" style="width:100%; padding:12px; border:2px solid var(--border-color); border-radius:8px;">
                        </div>
                        <div style="margin-bottom:16px;">
                            <label style="display:block; font-weight:600; margin-bottom:8px;">OR Username:</label>
                            <input type="text" x-model="form.username" style="width:100%; padding:12px; border:2px solid var(--border-color); border-radius:8px;">
                        </div>
                        <div style="margin-bottom:16px;">
                            <label style="display:block; font-weight:600; margin-bottom:8px;">Password: <span style="color:red;">*</span></label>
                            <input type="text" x-model="form.password" required style="width:100%; padding:12px; border:2px solid var(--border-color); border-radius:8px;">
                        </div>
                    </div>
                </template>
                
                {{-- License Field --}}
                <template x-if="form.account_type === 'license'">
                    <div style="margin-bottom:16px;">
                        <label style="display:block; font-weight:600; margin-bottom:8px;">License Code: <span style="color:red;">*</span></label>
                        <input type="text" x-model="form.license_code" required style="width:100%; padding:12px; border:2px solid var(--border-color); border-radius:8px;">
                    </div>
                </template>
                
                {{-- Notes --}}
                <div style="margin-bottom:24px;">
                    <label style="display:block; font-weight:600; margin-bottom:8px;">Notes (Optional):</label>
                    <textarea x-model="form.notes" rows="3" style="width:100%; padding:12px; border:2px solid var(--border-color); border-radius:8px; resize:vertical;"></textarea>
                </div>
                
                {{-- Actions --}}
                <div style="display:flex; gap:12px; justify-content:flex-end;">
                    <button type="button" @click="closeModal()" class="admin-header__btn admin-header__btn--secondary">
                        Cancel
                    </button>
                    <button type="submit" class="admin-header__btn" :disabled="saving">
                        <span x-show="!saving" x-text="editMode ? 'Update Stock' : 'Add Stock'"></span>
                        <span x-show="saving">Saving...</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('styles')
<style>
[x-cloak] { display: none !important; }

/* Stat cards from dashboard */
.dash-stats {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 16px;
}
.stat-card {
    background: var(--color-white);
    border: var(--border-width) solid var(--border-color);
    border-radius: 12px;
    padding: 20px;
    box-shadow: var(--shadow-brutal);
    position: relative;
    overflow: hidden;
}
.stat-card__bar { position: absolute; top: 0; left: 0; width: 100%; height: 4px; }
.stat-card__head { margin-bottom: 10px; }
.stat-card__icon { width: 44px; height: 44px; border: 2px solid var(--border-color); border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 1.4rem; }
.stat-card__value { font-family: var(--font-heading); font-size: 1.5rem; font-weight: 700; margin-bottom: 2px; line-height: 1.2; }
.stat-card__label { font-size: .85rem; color: #666; }

/* Mobile Responsive */
@media (max-width: 1100px) {
    .dash-stats { grid-template-columns: repeat(2, 1fr); }
}

@media (max-width: 768px) {
    .dash-stats { grid-template-columns: repeat(2, 1fr); gap: 12px; }
    .stat-card { padding: 16px; }
    .stat-card__value { font-size: 1.4rem; }
    
    /* Hide table, show cards */
    .dash-table-wrap { display: none !important; }
    .dash-order-cards { display: block !important; }
}

@media (max-width: 480px) {
    .dash-stats { grid-template-columns: 1fr 1fr; gap: 10px; }
    .stat-card__value { font-size: 1.2rem; }
    .stat-card__icon { width: 36px; height: 36px; font-size: 1.1rem; }
}
</style>
@endpush

@push('scripts')
<script>
function stockManager(variantId) {
    return {
        // State
        variantId: variantId,
        stocks: [],
        meta: { total: 0, available: 0, reserved: 0, sold: 0 },
        loading: false,
        search: '',
        status: '',
        
        // Modal state
        modalOpen: false,
        editMode: false,
        saving: false,
        form: {
            id: null,
            account_type: 'credentials',
            email: '',
            username: '',
            password: '',
            license_code: '',
            notes: ''
        },
        
        // Bulk import state
        bulkType: 'credentials',
        bulkData: '',
        preview: [],
        
        // Initialize
        init() {
            this.loadStocks();
        },
        
        // Load stocks from API
        async loadStocks() {
            this.loading = true;
            try {
                const params = new URLSearchParams({
                    search: this.search,
                    status: this.status,
                    per_page: 100
                });
                
                const response = await fetch(`/admin/stocks/variant/${this.variantId}?${params}`, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    }
                });
                
                if (!response.ok) throw new Error('Failed to load stocks');
                
                const data = await response.json();
                this.stocks = data.data;
                this.meta = data.meta;
            } catch (error) {
                console.error('Load stocks error:', error);
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Failed to load stocks. Please try again.',
                    confirmButtonColor: '#F96854'
                });
            } finally {
                this.loading = false;
            }
        },
        
        // Open add modal
        openAddModal() {
            this.editMode = false;
            this.form = {
                id: null,
                account_type: 'credentials',
                email: '',
                username: '',
                password: '',
                license_code: '',
                notes: ''
            };
            this.modalOpen = true;
        },
        
        // Open edit modal
        openEditModal(stock) {
            this.editMode = true;
            this.form = {
                id: stock.id,
                account_type: stock.account_type,
                email: stock.email || '',
                username: stock.username || '',
                password: stock.password || '',
                license_code: stock.license_code || '',
                notes: stock.notes || ''
            };
            this.modalOpen = true;
        },
        
        // Close modal
        closeModal() {
            this.modalOpen = false;
        },
        
        // Save stock (create or update)
        async saveStock() {
            this.saving = true;
            try {
                const url = this.editMode 
                    ? `/admin/stocks/${this.form.id}` 
                    : `/admin/stocks/variant/${this.variantId}`;
                    
                const method = this.editMode ? 'PATCH' : 'POST';
                
                const response = await fetch(url, {
                    method: method,
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify(this.form)
                });
                
                const data = await response.json();
                
                if (!response.ok) {
                    throw new Error(data.error || 'Failed to save stock');
                }
                
                // Success
                Swal.fire({
                    icon: 'success',
                    title: 'Success!',
                    text: data.message,
                    timer: 2000,
                    showConfirmButton: false
                });
                
                this.closeModal();
                this.loadStocks();
            } catch (error) {
                console.error('Save stock error:', error);
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: error.message || 'Failed to save stock. Please try again.',
                    confirmButtonColor: '#F96854'
                });
            } finally {
                this.saving = false;
            }
        },
        
        // Delete stock
        async deleteStock(stockId) {
            const result = await Swal.fire({
                title: 'Delete Stock?',
                text: 'This action cannot be undone',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#F96854',
                cancelButtonColor: '#666',
                confirmButtonText: 'Yes, delete it!',
                cancelButtonText: 'Cancel'
            });
            
            if (!result.isConfirmed) return;
            
            try {
                const response = await fetch(`/admin/stocks/${stockId}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json'
                    }
                });
                
                const data = await response.json();
                
                if (!response.ok) {
                    throw new Error(data.error || 'Failed to delete stock');
                }
                
                // Success
                Swal.fire({
                    icon: 'success',
                    title: 'Deleted!',
                    text: data.message,
                    timer: 2000,
                    showConfirmButton: false
                });
                
                this.loadStocks();
            } catch (error) {
                console.error('Delete stock error:', error);
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: error.message || 'Failed to delete stock. Please try again.',
                    confirmButtonColor: '#F96854'
                });
            }
        },
        
        // Parse preview for bulk import
        async parsePreview() {
            if (!this.bulkData || !this.bulkType) return;
            
            try {
                const response = await fetch('/admin/stocks/parse', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        data: this.bulkData,
                        account_type: this.bulkType
                    })
                });
                
                const data = await response.json();
                
                if (!response.ok) {
                    throw new Error(data.error || 'Failed to parse data');
                }
                
                this.preview = data.preview;
                
                Swal.fire({
                    icon: 'info',
                    title: 'Preview Ready',
                    text: `${data.summary.valid} valid, ${data.summary.invalid} invalid`,
                    timer: 2000,
                    showConfirmButton: false
                });
            } catch (error) {
                console.error('Parse preview error:', error);
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: error.message || 'Failed to parse data. Please try again.',
                    confirmButtonColor: '#F96854'
                });
            }
        },
        
        // Bulk import
        async bulkImport() {
            if (!this.bulkData || !this.bulkType || this.preview.length === 0) return;
            
            const validCount = this.preview.filter(p => p.status === 'valid').length;
            
            const result = await Swal.fire({
                title: 'Import Stocks?',
                text: `Import ${validCount} valid stocks?`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#F96854',
                cancelButtonColor: '#666',
                confirmButtonText: 'Yes, import!',
                cancelButtonText: 'Cancel'
            });
            
            if (!result.isConfirmed) return;
            
            try {
                // Show loading
                Swal.fire({
                    title: 'Importing...',
                    text: 'Please wait',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });
                
                const response = await fetch(`/admin/stocks/variant/${this.variantId}/bulk`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        data: this.bulkData,
                        account_type: this.bulkType
                    })
                });
                
                const data = await response.json();
                
                if (!response.ok) {
                    throw new Error(data.error || 'Failed to import stocks');
                }
                
                // Success
                Swal.fire({
                    icon: 'success',
                    title: 'Success!',
                    text: data.message,
                    confirmButtonColor: '#F96854'
                });
                
                // Reset bulk import
                this.bulkData = '';
                this.preview = [];
                
                // Reload stocks
                this.loadStocks();
            } catch (error) {
                console.error('Bulk import error:', error);
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: error.message || 'Failed to import stocks. Please try again.',
                    confirmButtonColor: '#F96854'
                });
            }
        },
        
        // Format date
        formatDate(dateString) {
            if (!dateString) return '-';
            const date = new Date(dateString);
            return date.toLocaleDateString('id-ID', { 
                day: 'numeric', 
                month: 'short', 
                year: 'numeric',
                hour: '2-digit',
                minute: '2-digit'
            });
        }
    }
}
</script>
@endpush

@endsection
