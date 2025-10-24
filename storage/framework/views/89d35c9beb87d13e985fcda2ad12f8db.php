<nav class="navbar">
    <div class="container">
        <div class="nav-content">
            <a href="<?php echo e(route('home')); ?>" class="logo">🎣 Rzen Pancing</a>
            <form action="<?php echo e(route('products.index')); ?>" method="GET" class="search-form">
                <input type="text" name="q" placeholder="Cari produk..." value="<?php echo e(request('q')); ?>" class="search-input">
                <button type="submit" class="search-btn">🔍</button>
            </form>
            <ul class="nav-links">
                <li><a href="<?php echo e(route('home')); ?>" class="<?php echo e(request()->routeIs('home') ? 'active' : ''); ?>">Beranda</a></li>
                <li><a href="<?php echo e(route('about')); ?>" class="<?php echo e(request()->routeIs('about') ? 'active' : ''); ?>">Tentang</a></li>
                <li><a href="<?php echo e(route('products.index')); ?>" class="<?php echo e(request()->routeIs('products.*') ? 'active' : ''); ?>">Produk</a></li>
                <li><a href="<?php echo e(route('contact')); ?>" class="<?php echo e(request()->routeIs('contact') ? 'active' : ''); ?>">Kontak</a></li>
            </ul>
            <button class="mobile-menu-btn" id="mobile-menu-toggle">☰</button>
        </div>
    </div>
</nav>
<?php /**PATH C:\Users\MSI GF\Herd\laravel_rzenpancing\resources\views/layout/partials/navbar.blade.php ENDPATH**/ ?>