<nav class="navbar">
    <div class="container">
        <div class="nav-content">
            <a href="{{ route('home') }}" class="logo">🎣 Rzen Pancing</a>
            <form action="{{ route('products.index') }}" method="GET" class="search-form">
                <input type="text" name="q" placeholder="Cari produk..." value="{{ request('q') }}" class="search-input">
                <button type="submit" class="search-btn">🔍</button>
            </form>
            <ul class="nav-links">
                <li><a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Beranda</a></li>
                <li><a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'active' : '' }}">Tentang</a></li>
                <li><a href="{{ route('products.index') }}" class="{{ request()->routeIs('products.*') ? 'active' : '' }}">Produk</a></li>
                <li><a href="{{ route('contact') }}" class="{{ request()->routeIs('contact') ? 'active' : '' }}">Kontak</a></li>
            </ul>
            <button class="mobile-menu-btn" id="mobile-menu-toggle">☰</button>
        </div>
    </div>
</nav>
