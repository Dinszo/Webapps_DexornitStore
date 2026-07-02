@extends('layouts.app')

@section('title', $product->name . ' - Detail Produk')

@section('content')

<section class="product-detail" style="padding: 120px 0 60px; background: var(--color-white);">
    <div class="container">
        <!-- Back Button -->
        <div style="margin-bottom: 24px;">
            <a href="{{ route('home') }}" style="display: inline-flex; align-items: center; gap: 8px; color: var(--color-black); text-decoration: none; font-weight: 500; transition: all var(--transition-fast);">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
                Kembali ke Katalog
            </a>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 40px; margin-bottom: 60px;">
            <!-- Product Image/Logo Section -->
            <div>
                <div style="background: var(--color-light-gray); border: var(--border-width) solid var(--border-color); border-radius: var(--border-radius); padding: 40px; text-align: center; margin-bottom: 20px;">
                    @if($product->logo_path)
                        <img src="{{ asset('storage/' . $product->logo_path) }}" alt="{{ $product->name }}" style="width: 200px; height: 200px; object-fit: contain; border-radius: var(--border-radius);">
                    @else
                        <div style="font-size: 8rem; line-height: 1;">{{ $product->emoji ?? '📦' }}</div>
                    @endif
                </div>

                <!-- Additional Images -->
                @if($product->images->count() > 0)
                    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(100px, 1fr)); gap: 12px;">
                        @foreach($product->images as $image)
                            <div style="background: var(--color-white); border: var(--border-width) solid var(--border-color); border-radius: var(--border-radius); padding: 12px; cursor: pointer;">
                                <img src="{{ asset('storage/' . $image->image_path) }}" alt="{{ $product->name }}" style="width: 100%; height: 100px; object-fit: contain;">
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- Product Info Section -->
            <div>
                <!-- Category Badge -->
                <div style="display: inline-block; background: {{ $product->category->color }}20; color: {{ $product->category->color }}; padding: 6px 16px; border-radius: 20px; font-size: 0.9rem; font-weight: 500; margin-bottom: 16px;">
                    {{ $product->category->icon }} {{ $product->category->name }}
                </div>

                <!-- Product Name -->
                <h1 style="font-family: var(--font-heading); font-size: 2.5rem; font-weight: 700; margin-bottom: 16px; color: var(--color-black);">
                    {{ $product->name }}
                </h1>

                <!-- Short Description -->
                <p style="font-size: 1.1rem; color: #555; margin-bottom: 24px; line-height: 1.6;">
                    {{ $product->short_description }}
                </p>

                <!-- Price Range -->
                <div style="background: var(--color-pastel-yellow); border: var(--border-width) solid var(--border-color); border-radius: var(--border-radius); padding: 20px; margin-bottom: 24px; box-shadow: 4px 4px 0px var(--color-black);">
                    @if($product->min_price)
                        <div style="font-size: 0.9rem; color: #666; margin-bottom: 4px;">Harga Mulai Dari</div>
                        <div style="font-size: 2rem; font-weight: 700; color: var(--color-coral);">
                            Rp {{ number_format($product->min_price, 0, ',', '.') }}
                        </div>
                    @else
                        <div style="font-size: 1.2rem; font-weight: 600; color: #666;">
                            Hubungi untuk informasi harga
                        </div>
                    @endif
                </div>

                <!-- Full Description -->
                @if($product->full_description)
                    <div style="margin-bottom: 32px;">
                        <h3 style="font-size: 1.3rem; font-weight: 600; margin-bottom: 12px; color: var(--color-black);">
                            📋 Deskripsi Produk
                        </h3>
                        <div style="background: var(--color-light-gray); border: var(--border-width) solid var(--border-color); border-radius: var(--border-radius); padding: 20px; line-height: 1.8; color: #444;">
                            {!! nl2br(e($product->full_description)) !!}
                        </div>
                    </div>
                @endif

                <!-- Variants Section -->
                @if($product->variants->count() > 0)
                    <div style="margin-bottom: 32px;">
                        <h3 style="font-size: 1.3rem; font-weight: 600; margin-bottom: 16px; color: var(--color-black);">
                            🎯 Pilihan Varian
                        </h3>
                        <div style="display: grid; gap: 16px;">
                            @foreach($product->variants as $variant)
                                <div style="background: var(--color-white); border: var(--border-width) solid var(--border-color); border-radius: var(--border-radius); padding: 20px; transition: all var(--transition-fast);">
                                    <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 12px;">
                                        <div style="flex: 1;">
                                            <h4 style="font-size: 1.1rem; font-weight: 600; margin-bottom: 8px; color: var(--color-black);">
                                                {{ $variant->variant_name }}
                                            </h4>
                                            @if($variant->description)
                                                <p style="font-size: 0.9rem; color: #666; margin-bottom: 8px;">
                                                    {{ $variant->description }}
                                                </p>
                                            @endif
                                        </div>
                                        <div style="text-align: right;">
                                            <div style="font-size: 1.5rem; font-weight: 700; color: var(--color-coral);">
                                                Rp {{ number_format($variant->price, 0, ',', '.') }}
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Stock Status -->
                                    <div style="display: flex; align-items: center; justify-content: space-between;">
                                        @if($variant->available_stock_count > 0)
                                            <span style="background: #efe; color: #393; padding: 6px 12px; border-radius: 6px; font-size: 0.85rem; font-weight: 600;">
                                                ✅ Stok: {{ $variant->available_stock_count }} tersedia
                                            </span>
                                        @else
                                            <span style="background: #fee; color: #c33; padding: 6px 12px; border-radius: 6px; font-size: 0.85rem; font-weight: 600;">
                                                ❌ Stok Habis
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- Warranty Section -->
                @if($product->warranty)
                    <div style="margin-bottom: 32px;">
                        <h3 style="font-size: 1.3rem; font-weight: 600; margin-bottom: 12px; color: var(--color-black);">
                            🛡️ Garansi
                        </h3>
                        <div style="background: var(--color-pastel-purple); border: var(--border-width) solid var(--border-color); border-radius: var(--border-radius); padding: 20px; line-height: 1.8; color: #444;">
                            {!! nl2br(e($product->warranty)) !!}
                        </div>
                    </div>
                @endif

                <!-- Terms & Conditions -->
                @if($product->terms_conditions)
                    <div style="margin-bottom: 32px;">
                        <h3 style="font-size: 1.3rem; font-weight: 600; margin-bottom: 12px; color: var(--color-black);">
                            📜 Syarat & Ketentuan
                        </h3>
                        <div style="background: var(--color-white); border: var(--border-width) solid var(--border-color); border-radius: var(--border-radius); padding: 20px; line-height: 1.8; color: #444;">
                            {!! nl2br(e($product->terms_conditions)) !!}
                        </div>
                    </div>
                @endif

                <!-- Order CTA -->
                <div style="background: var(--color-light-gray); border: var(--border-width) solid var(--border-color); border-radius: var(--border-radius); padding: 24px; text-align: center;">
                    <h3 style="font-size: 1.3rem; font-weight: 600; margin-bottom: 12px; color: var(--color-black);">
                        Tertarik dengan produk ini?
                    </h3>
                    <p style="color: #666; margin-bottom: 20px;">
                        Hubungi kami untuk melakukan pemesanan atau informasi lebih lanjut
                    </p>
                    <div style="display: flex; gap: 12px; justify-content: center; flex-wrap: wrap;">
                        <a href="https://wa.me/6285961450279" target="_blank" class="btn btn--primary" style="display: inline-flex; align-items: center; gap: 8px; padding: 14px 28px; background: #25D366; color: white; text-decoration: none; border: var(--border-width) solid var(--color-black); border-radius: var(--border-radius); font-weight: 600; box-shadow: 4px 4px 0px var(--color-black); transition: all var(--transition-fast);">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                            Hubungi via WhatsApp
                        </a>
                        <a href="{{ route('home') }}" class="btn btn--secondary" style="display: inline-flex; align-items: center; gap: 8px; padding: 14px 28px; background: var(--color-white); color: var(--color-black); text-decoration: none; border: var(--border-width) solid var(--border-color); border-radius: var(--border-radius); font-weight: 600; box-shadow: 4px 4px 0px var(--color-black); transition: all var(--transition-fast);">
                            Lihat Produk Lain
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
    @media (max-width: 768px) {
        .container > div {
            grid-template-columns: 1fr !important;
        }
    }
</style>

@endsection
