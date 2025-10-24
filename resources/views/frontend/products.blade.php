@extends('layout.app')

@section('title', 'Produk - Rzen Pancing')

@section('content')
<section class="page-header">
    <div class="container">
        <h1>Katalog Produk</h1>
        @if(request('q'))
            <p>Menampilkan hasil pencarian untuk: "<strong>{{ request('q') }}</strong>"</p>
        @endif
    </div>
</section>

<section class="products-section">
    <div class="container">
        @if($products->count() > 0)
            <div class="products-grid">
                @foreach($products as $product)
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
            <div class="pagination">
                {{ $products->appends(request()->query())->links() }}
            </div>
        @else
            <div class="empty-state">
                @if(request('q'))
                    <h3>Tidak ada produk ditemukan</h3>
                    <p>Coba kata kunci lain atau jelajahi semua produk kami.</p>
                    <a href="{{ route('products.index') }}" class="btn-detail">Lihat Semua Produk</a>
                @else
                    <h3>Belum ada produk</h3>
                    <p>Produk akan segera ditambahkan.</p>
                @endif
            </div>
        @endif
    </div>
</section>
@endsection
