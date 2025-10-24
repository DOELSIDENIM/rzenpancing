

<?php $__env->startSection('title', 'Produk - Rzen Pancing'); ?>

<?php $__env->startSection('content'); ?>
<section class="page-header">
    <div class="container">
        <h1>Katalog Produk</h1>
        <?php if(request('q')): ?>
            <p>Menampilkan hasil pencarian untuk: "<strong><?php echo e(request('q')); ?></strong>"</p>
        <?php endif; ?>
    </div>
</section>

<section class="products-section">
    <div class="container">
        <?php if($products->count() > 0): ?>
            <div class="products-grid">
                <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="product-card fade-up">
                    <div class="product-image">
                        <?php if($product->primaryImage): ?>
                            <img src="<?php echo e(asset('storage/' . $product->primaryImage->image_path)); ?>" alt="<?php echo e($product->name); ?>">
                        <?php else: ?>
                            <span style="font-size: 80px;"><?php echo e($product->category->icon); ?></span>
                        <?php endif; ?>
                    </div>
                    <div class="product-info">
                        <h3><?php echo e($product->name); ?></h3>
                        <p><?php echo e(Str::limit($product->description, 80)); ?></p>
                        <div class="product-price">Rp <?php echo e(number_format($product->price, 0, ',', '.')); ?></div>
                        <a href="<?php echo e(route('products.show', $product->slug)); ?>" class="btn-detail">Lihat Detail</a>
                    </div>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
            <div class="pagination">
                <?php echo e($products->appends(request()->query())->links()); ?>

            </div>
        <?php else: ?>
            <div class="empty-state">
                <?php if(request('q')): ?>
                    <h3>Tidak ada produk ditemukan</h3>
                    <p>Coba kata kunci lain atau jelajahi semua produk kami.</p>
                    <a href="<?php echo e(route('products.index')); ?>" class="btn-detail">Lihat Semua Produk</a>
                <?php else: ?>
                    <h3>Belum ada produk</h3>
                    <p>Produk akan segera ditambahkan.</p>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\MSI GF\Herd\laravel_rzenpancing\resources\views/frontend/products.blade.php ENDPATH**/ ?>