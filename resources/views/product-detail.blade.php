@extends('layouts.app')

@section('title', $product->name . ' - Dexornit Store')

@section('content')

<section class="product-detail" style="padding: 120px 0 80px; background: var(--color-cream);">
    <div class="container">
        <div class="product-detail__grid">
            <!-- Product Images -->
            <div class="product-detail__image-wrapper">
                <div class="product-detail__image-card">
                    @if($product->images->isNotEmpty())
                        <img src="{{ asset('storage/' . $product->images->first()->image_path) }}" alt="{{ $product->name }}" class="product-detail__image">
                    @else
                        <div class="product-detail__emoji-placeholder">
                            {{ $product->emoji }}
                        </div>
                    @endif
                </div>
            </div>

            <!-- Product Info -->
            <div class="product-detail__info-wrapper">
                <div class="product-detail__info-card">
                    @if($product->category)
                        <span class="product-detail__category" style="background: {{ $product->category->color }};">
                            {{ $product->category->icon }} {{ $product->category->name }}
                        </span>
                    @endif
                    
                    <h1 class="product-detail__title">
                        @if($product->logo_path)
                            <img src="{{ asset('storage/' . $product->logo_path) }}" alt="{{ $product->name }}" style="width: 48px; height: 48px; object-fit: contain; display: inline-block; vertical-align: middle; margin-right: 12px;">
                        @else
                            {{ $product->emoji }}
                        @endif
                        {{ $product->name }}
                    </h1>
                    
                    <p class="product-detail__description">
                        {{ $product->full_description }}
                    </p>

                    @if($product->variants->isNotEmpty())
                        <h3 class="product-detail__variants-title">Pilihan Paket:</h3>
                        <div class="product-detail__variants">
                            @foreach($product->variants as $variant)
                                <div class="variant-card {{ $variant->available_stock == 0 ? 'variant-card--out-of-stock' : '' }}">
                                    <div class="variant-card__header">
                                        <h4 class="variant-card__name">{{ $variant->variant_name }}</h4>
                                        <div class="variant-card__price-wrapper">
                                            <div class="variant-card__price">
                                                Rp {{ number_format($variant->price, 0, ',', '.') }}
                                            </div>
                                            @if($variant->wholesale_price)
                                                <div class="variant-card__wholesale">
                                                    Grosir: Rp {{ number_format($variant->wholesale_price, 0, ',', '.') }}
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                    <p class="variant-card__description">{{ $variant->description }}</p>
                                    <div class="variant-card__stock-wrapper">
                                        @if($variant->available_stock > 0)
                                            <span class="variant-card__stock variant-card__stock--available">
                                                ✓ Stok Tersedia: {{ $variant->available_stock }}
                                            </span>
                                        @else
                                            <span class="variant-card__stock variant-card__stock--out">
                                                ✗ Stok Habis
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif

                    @if($product->warranty)
                        <div class="product-detail__warranty">
                            <h4>🛡️ Garansi:</h4>
                            <p>{{ $product->warranty }}</p>
                        </div>
                    @endif

                    @if($product->terms_conditions)
                        <div class="product-detail__terms">
                            <h4>📋 Syarat & Ketentuan:</h4>
                            <p>{{ $product->terms_conditions }}</p>
                        </div>
                    @endif

                    @guest
                        <a href="{{ route('login') }}" class="btn btn--primary btn--lg product-detail__cta">
                            🔐 Login untuk Membeli
                        </a>
                    @else
                        @php
                            $hasStock = $product->variants->sum(function($v) { return $v->available_stock; }) > 0;
                        @endphp
                        
                        @if($hasStock)
                            <a href="{{ route('customer.orders.create', ['product' => $product->id]) }}" class="btn btn--primary btn--lg product-detail__cta">
                                🛒 Beli Sekarang
                            </a>
                        @else
                            <button class="btn btn--disabled btn--lg product-detail__cta" disabled>
                                Stok Habis
                            </button>
                        @endif
                    @endguest
                </div>
            </div>
        </div>

        <div class="product-detail__back">
            <a href="{{ route('home') }}#products" class="btn btn--secondary">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
                Kembali ke Produk
            </a>
        </div>
    </div>
</section>

@endsection
