@extends('layouts.app')

@section('title', isset($category) ? $category->name . ' - Katalog Produk' : 'Katalog Produk - Dexornit Store')

@section('content')

<section class="catalog-hero" style="background: linear-gradient(135deg, var(--color-pastel-yellow) 0%, var(--color-pastel-purple) 100%); padding: 80px 0 40px; margin-top: 80px;">
    <div class="container">
        <div style="text-align: center; max-width: 700px; margin: 0 auto;">
            <h1 style="font-family: var(--font-heading); font-size: 2.5rem; font-weight: 700; margin-bottom: 16px; color: var(--color-black);">
                @if(isset($category))
                    {{ $category->icon }} {{ $category->name }}
                @else
                    🛍️ Katalog Produk Digital
                @endif
            </h1>
            <p style="font-size: 1.1rem; color: #333; margin-bottom: 32px;">
                @if(isset($category))
                    Temukan produk digital terbaik di kategori {{ $category->name }}
                @else
                    Jelajahi berbagai produk digital berkualitas dengan harga terbaik
                @endif
            </p>
        </div>
    </div>
</section>

<section class="catalog-content" style="padding: 60px 0;">
    <div class="container">
        <!-- Category Filter -->
        <div class="products__filter" id="category-filter" style="margin-bottom: 40px; display: flex; flex-wrap: wrap; gap: 12px; justify-content: center;">
            <a href="{{ route('home') }}" 
               class="products__filter-btn {{ !isset($category) ? 'active' : '' }}" 
               style="text-decoration: none;">
                Semua Produk
            </a>
            @foreach($categories as $cat)
                <a href="{{ route('customer.catalog.category', $cat->slug) }}" 
                   class="products__filter-btn {{ isset($category) && $category->id === $cat->id ? 'active' : '' }}"
                   style="text-decoration: none;">
                    {{ $cat->icon }} {{ $cat->name }}
                </a>
            @endforeach
        </div>

        <!-- Product Grid -->
        @if($products->count() > 0)
            <div class="products__grid" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 24px;">
                @foreach($products as $product)
                    <div class="product-card" style="background: var(--color-white); border: var(--border-width) solid var(--border-color); border-radius: var(--border-radius); padding: 20px; transition: all var(--transition-fast); position: relative;">
                        <!-- Product Logo -->
                        <div style="width: 80px; height: 80px; margin: 0 auto 16px; display: flex; align-items: center; justify-content: center; background: var(--color-light-gray); border: var(--border-width) solid var(--border-color); border-radius: var(--border-radius); font-size: 2.5rem;">
                            @if($product->logo_path)
                                <img src="{{ asset('storage/' . $product->logo_path) }}" alt="{{ $product->name }}" style="width: 100%; height: 100%; object-fit: contain; border-radius: var(--border-radius);">
                            @else
                                {{ $product->emoji ?? '📦' }}
                            @endif
                        </div>

                        <!-- Product Info -->
                        <div style="text-align: center;">
                            <h3 style="font-family: var(--font-heading); font-size: 1.2rem; font-weight: 600; margin-bottom: 8px; color: var(--color-black);">
                                {{ $product->name }}
                            </h3>
                            <p style="font-size: 0.9rem; color: #666; margin-bottom: 16px; min-height: 40px;">
                                {{ Str::limit($product->short_description, 80) }}
                            </p>

                            <!-- Category Badge -->
                            <div style="display: inline-block; background: {{ $product->category->color }}20; color: {{ $product->category->color }}; padding: 4px 12px; border-radius: 20px; font-size: 0.8rem; font-weight: 500; margin-bottom: 12px;">
                                {{ $product->category->icon }} {{ $product->category->name }}
                            </div>

                            <!-- Price -->
                            <div style="margin-bottom: 16px;">
                                @if($product->min_price)
                                    <span style="font-size: 1.5rem; font-weight: 700; color: var(--color-coral);">
                                        Rp {{ number_format($product->min_price, 0, ',', '.') }}
                                    </span>
                                    <span style="font-size: 0.85rem; color: #888; display: block;">
                                        Mulai dari
                                    </span>
                                @else
                                    <span style="font-size: 1rem; color: #888;">
                                        Hubungi untuk harga
                                    </span>
                                @endif
                            </div>

                            <!-- Stock Indicator -->
                            @php
                                $totalStock = $product->variants->sum(function($variant) {
                                    return $variant->digitalStocks->where('status', 'available')->count();
                                });
                            @endphp
                            @if($totalStock === 0)
                                <div style="background: #fee; color: #c33; padding: 6px 12px; border-radius: 6px; font-size: 0.85rem; font-weight: 600; margin-bottom: 12px;">
                                    ❌ Stok Habis
                                </div>
                            @else
                                <div style="background: #efe; color: #393; padding: 6px 12px; border-radius: 6px; font-size: 0.85rem; font-weight: 600; margin-bottom: 12px;">
                                    ✅ Tersedia
                                </div>
                            @endif

                            <!-- View Detail Button -->
                            <a href="{{ route('customer.catalog.show', $product->id) }}" 
                               class="btn btn--primary btn--full" 
                               style="display: block; text-decoration: none; text-align: center; padding: 12px; background: var(--color-coral); color: var(--color-white); border: var(--border-width) solid var(--color-black); border-radius: var(--border-radius); font-weight: 600; box-shadow: 3px 3px 0px var(--color-black); transition: all var(--transition-fast);">
                                Lihat Detail
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div style="text-align: center; padding: 60px 20px; background: var(--color-light-gray); border: var(--border-width) solid var(--border-color); border-radius: var(--border-radius);">
                <div style="font-size: 4rem; margin-bottom: 16px;">📦</div>
                <h3 style="font-size: 1.5rem; font-weight: 600; margin-bottom: 8px; color: var(--color-black);">
                    Tidak Ada Produk
                </h3>
                <p style="color: #666; margin-bottom: 24px;">
                    @if(isset($category))
                        Belum ada produk di kategori {{ $category->name }}
                    @else
                        Belum ada produk yang tersedia saat ini
                    @endif
                </p>
                <a href="{{ route('home') }}" class="btn btn--secondary">
                    Lihat Semua Kategori
                </a>
            </div>
        @endif
    </div>
</section>

<style>
    .product-card:hover {
        transform: translateY(-4px);
        box-shadow: 6px 6px 0px var(--color-black);
    }

    .products__filter-btn {
        padding: 10px 20px;
        background: var(--color-white);
        border: var(--border-width) solid var(--border-color);
        border-radius: 50px;
        font-size: 0.95rem;
        font-weight: 500;
        cursor: pointer;
        transition: all var(--transition-fast);
        color: var(--color-black);
    }

    .products__filter-btn:hover {
        background: var(--color-light-gray);
        box-shadow: 3px 3px 0px var(--color-black);
    }

    .products__filter-btn.active {
        background: var(--color-coral);
        color: var(--color-white);
        box-shadow: 3px 3px 0px var(--color-black);
    }
</style>

@endsection
