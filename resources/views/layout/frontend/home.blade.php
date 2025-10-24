@extends('layout.app')

@section('title', 'Beranda - Rzen Pancing')

@section('content')
<!-- Hero Section -->
<section class="hero">
    <div class="container">
        <div class="hero-content fade-in">
            <h1>Toko Alat Pancing<br>Terlengkap & Terpercaya</h1>
            <p class="hero-subtitle">Joran berkualitas, reel premium, dan aksesoris lengkap untuk membantu Anda mendapatkan tangkapan terbaik</p>
            <a href="{{ route('products.index') }}" class="cta-button">Lihat Katalog Lengkap</a>
        </div>
    </div>
</section>

<!-- Categories Section -->
<section class="features">
    <div class="container">
        <div class="features-grid">
            @foreach($categories as $category)
            <a href="{{ route('category.show', $category->slug) }}" class="feature-card fade-up">
                <div class="feature-icon float-animation">{{ $category->icon }}</div>
                <h3>{{ $category->name }}</h3>
                <p>{{ $category->description }}</p>
            </a>
            @endforeach
        </div>
    </div>
</section>

<!-- Featured Products -->
<section class="products-preview">
    <div class="container">
        <h2 class="section-title fade-in">Produk Unggulan Kami</h2>
        <div class="products-grid">
            @foreach($featuredProducts as $product)
            <div class="product-card fade-up">
                <div class="product-image">
                    @if($product->primaryImage)
                        <img src="{{ asset('storage/' . $product->primaryImage->image_path) }}" alt="{{ $product->name }}">
                    @else
                        <span style="font-size: 80px;">{{ $product->category->icon }}</span>
                    @endif
                </div>
                <div class="product-info">
                    <h3>{{ $product->name }}</h3>
                    <p>{{ Str::limit($product->description, 80) }}</p>
                    <div class="product-price">Rp {{ number_format($product->price, 0, ',', '.') }}</div>
                    <a href="{{ route('products.show', $product->slug) }}" class="btn-detail">Lihat Detail</a>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endsection