@extends('layout.app')

@section('title', $category->name . ' - Rzen Pancing')

@section('content')
<section class="category-page">
    <div class="container">
        <div class="page-header fade-in">
            <span class="category-icon">{{ $category->icon }}</span>
            <h1>{{ $category->name }}</h1>
            <p>{{ $category->description }}</p>
        </div>

        <div class="products-grid">
            @forelse($category->products as $product)
            <div class="product-card fade-up">
                <div class="product-image">
                    @if($product->primaryImage)
                        <img src="{{ asset('storage/' . $product->primaryImage->image_path) }}" alt="{{ $product->name }}">
                    @else
                        <span style="font-size: 80px;">{{ $category->icon }}</span>
                    @endif
                </div>
                <div class="product-info">
                    <h3>{{ $product->name }}</h3>
                    <p>{{ Str::limit($product->description, 100) }}</p>
                    <div class="product-price">Rp {{ number_format($product->price, 0, ',', '.') }}</div>
                    <div class="product-meta">
                        <span class="stock {{ $product->stock > 0 ? 'in-stock' : 'out-stock' }}">
                            {{ $product->stock > 0 ? 'Stok: ' . $product->stock : 'Habis' }}
                        </span>
                    </div>
                    <a href="{{ route('products.show', $product->slug) }}" class="btn-detail">Lihat Detail</a>
                </div>
            </div>
            @empty
            <div class="empty-state">
                <p>Belum ada produk di kategori ini.</p>
            </div>
            @endforelse
        </div>
    </div>
</section>
@endsection