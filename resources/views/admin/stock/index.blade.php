@extends('admin.layouts.admin')

@section('title', 'Digital Stock Management')
@section('page-title', 'Digital Stock')

@section('content')

@if(session('success'))
    <div style="background:#DCFCE7; color:#166534; border:3px solid black; border-radius:12px; padding:14px 18px; margin-bottom:20px; font-weight:700; box-shadow:3px 3px 0 black;">
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div style="background:#FEE2E2; color:#991B1B; border:3px solid black; border-radius:12px; padding:14px 18px; margin-bottom:20px; font-weight:700; box-shadow:3px 3px 0 black;">
        {{ session('error') }}
    </div>
@endif

<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:24px; flex-wrap:wrap; gap:16px;">
    <p style="color:#666; font-size:0.95rem; margin:0;">
        Kelola stok digital untuk setiap varian produk. Klik <strong>Edit Stock</strong> untuk menambah atau mengubah akun/lisensi.
    </p>

    <form method="GET" action="{{ route('admin.stock.index') }}" style="display:flex; gap:12px; align-items:center; flex-wrap:wrap;">
        <input
            type="text"
            name="search"
            value="{{ request('search') }}"
            placeholder="Search product, category, or variant..."
            style="padding:10px 16px; border:2px solid black; border-radius:8px; font-size:0.9rem; min-width:260px; outline:none;"
        >

        <button type="submit" style="padding:10px 20px; background:#F97316; color:white; border:2px solid black; border-radius:8px; font-weight:700; cursor:pointer; box-shadow:3px 3px 0 black;">
            Search
        </button>

        @if(request('search'))
            <a href="{{ route('admin.stock.index') }}" style="padding:10px 20px; background:white; border:2px solid black; border-radius:8px; font-weight:700; text-decoration:none; color:black; box-shadow:3px 3px 0 black;">
                Clear
            </a>
        @endif
    </form>
</div>

<div style="background:white; border:3px solid black; border-radius:14px; padding:0; box-shadow:3px 3px 0 black; overflow:hidden;">
    @if($variants->count() > 0)
        <div style="overflow-x:auto;">
            <table style="width:100%; border-collapse:collapse; min-width:900px;">
                <thead style="background:#F9FAFB;">
                    <tr>
                        <th style="padding:16px 20px; text-align:left; font-weight:800; border-bottom:2px solid black;">Product Name</th>
                        <th style="padding:16px 20px; text-align:left; font-weight:800; border-bottom:2px solid black;">Variant Name</th>
                        <th style="padding:16px 20px; text-align:center; font-weight:800; border-bottom:2px solid black;">Total</th>
                        <th style="padding:16px 20px; text-align:center; font-weight:800; border-bottom:2px solid black;">Available</th>
                        <th style="padding:16px 20px; text-align:center; font-weight:800; border-bottom:2px solid black;">Reserved</th>
                        <th style="padding:16px 20px; text-align:center; font-weight:800; border-bottom:2px solid black;">Sold</th>
                        <th style="padding:16px 20px; text-align:center; font-weight:800; border-bottom:2px solid black;">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($variants as $variant)
                        @php
                            $product = $variant->product;
                            $category = $product?->category;
                        @endphp

                        <tr style="border-bottom:2px solid black;">
                            <td style="padding:16px 20px;">
                                <div style="font-weight:700; color:black; margin-bottom:4px;">
                                    {{ $product?->name ?? 'Produk tidak ditemukan' }}
                                </div>

                                <div style="font-size:0.8rem; color:#888;">
                                    {{ $category?->name ?? 'No Category' }}
                                </div>
                            </td>

                            <td style="padding:16px 20px;">
                                <div style="font-weight:700; color:black;">
                                    {{ $variant->variant_name ?? 'Varian tanpa nama' }}
                                </div>

                                <div style="font-size:0.8rem; color:#888;">
                                    Rp {{ number_format((float) $variant->price, 0, ',', '.') }}
                                </div>
                            </td>

                            <td style="padding:16px 20px; text-align:center;">
                                {{ (int) ($variant->total_stock ?? 0) }}
                            </td>

                            <td style="padding:16px 20px; text-align:center;">
                                {{ (int) ($variant->available_stock ?? 0) }}
                            </td>

                            <td style="padding:16px 20px; text-align:center;">
                                {{ (int) ($variant->reserved_stock ?? 0) }}
                            </td>

                            <td style="padding:16px 20px; text-align:center;">
                                {{ (int) ($variant->sold_stock ?? 0) }}
                            </td>

                            <td style="padding:16px 20px; text-align:center;">
                                <a href="{{ route('admin.stock.edit', $variant->id) }}" style="display:inline-flex; align-items:center; gap:6px; padding:8px 16px; background:#3B82F6; color:white; border-radius:8px; font-weight:700; text-decoration:none; box-shadow:2px 2px 0 black;">
                                    ✏️ Edit Stock
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <div style="text-align:center; padding:60px 20px; color:#888;">
            <div style="font-size:3rem; margin-bottom:16px;">📦</div>

            @if(request('search'))
                <p style="font-size:1.1rem; font-weight:700; margin-bottom:8px;">
                    Tidak ada varian yang cocok dengan pencarian.
                </p>
            @else
                <p style="font-size:1.1rem; font-weight:700; margin-bottom:8px;">
                    Belum ada varian produk.
                </p>
            @endif
        </div>
    @endif
</div>

@if($variants->hasPages())
    <div style="margin-top:24px; display:flex; justify-content:center;">
        {{ $variants->links() }}
    </div>
@endif

@endsection