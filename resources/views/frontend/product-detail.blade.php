@extends('layout.app')

@section('title', $product->name . ' - Rzen Pancing')

@section('content')
<section class="page-header">
    <div class="container">
        <h1>{{ $product->name }}</h1>
        <p>{{ $product->category->name }}</p>
    </div>
</section>

<section class="product-detail">
    <div class="container">
        <div class="product-detail-grid">
            <div class="product-images fade-in">
                @if($product->primaryImage)
                    <div class="main-image">
                        <img src="{{ asset('storage/' . $product->primaryImage->image_path) }}" alt="{{ $product->name }}" id="main-image">
                    </div>
                @else
                    <div class="main-image">
                        <span style="font-size: 200px;">{{ $product->category->icon }}</span>
                    </div>
                @endif

                @if($product->images->count() > 1)
                <div class="thumbnail-images">
                    @foreach($product->images as $image)
                    <img src="{{ asset('storage/' . $image->image_path) }}" alt="{{ $product->name }}" class="thumbnail" onclick="changeImage(this.src)">
                    @endforeach
                </div>
                @endif
            </div>

            <div class="product-info fade-up">
                <div class="product-price">Rp {{ number_format($product->price, 0, ',', '.') }}</div>

                <div class="product-meta">
                    <span class="stock {{ $product->stock > 0 ? 'in-stock' : 'out-stock' }}">
                        {{ $product->stock > 0 ? 'Stok Tersedia' : 'Stok Habis' }}
                    </span>
                </div>

                <div class="product-description">
                    <h3>Deskripsi Produk</h3>
                    <p>{{ $product->description }}</p>
                </div>

                <div class="product-actions">
                    <button class="btn-add-cart" {{ $product->stock <= 0 ? 'disabled' : '' }}>
                        {{ $product->stock > 0 ? 'Tambah ke Keranjang' : 'Stok Habis' }}
                    </button>
                    <a href="{{ route('products.index') }}" class="btn-back">Kembali ke Produk</a>
                </div>
            </div>
        </div>

        @if($relatedProducts->count() > 0)
        <section class="related-products">
            <h2 class="section-title fade-in">Produk Terkait</h2>
            <div class="products-grid">
                @foreach($relatedProducts as $relatedProduct)
                <div class="product-card fade-up">
                    <div class="product-image">
                        @if($relatedProduct->primaryImage)
                            <img src="{{ asset('storage/' . $relatedProduct->primaryImage->image_path) }}" alt="{{ $relatedProduct->name }}">
                        @else
                            <span style="font-size: 80px;">{{ $relatedProduct->category->icon }}</span>
                        @endif
                    </div>
                    <div class="product-info">
                        <h3>{{ $relatedProduct->name }}</h3>
                        <p>{{ Str::limit($relatedProduct->description, 80) }}</p>
                        <div class="product-price">Rp {{ number_format($relatedProduct->price, 0, ',', '.') }}</div>
                        <a href="{{ route('products.show', $relatedProduct->slug) }}" class="btn-detail">Lihat Detail</a>
                    </div>
                </div>
                @endforeach
            </div>
        </section>
        @endif
    </div>
</section>

<script>
function changeImage(src) {
    document.getElementById('main-image').src = src;
}
</script>
@endsection
