<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\CategoryController;
use App\Http\Controllers\Frontend\ProductController;

// Frontend Routes
Route::get('/', [HomeController::class, 'index'])->name('home');

Route::prefix('produk')->name('products.')->group(function () {
    Route::get('/', [ProductController::class, 'index'])->name('index');
    Route::get('/{slug}', [ProductController::class, 'show'])->name('show');
});

Route::get('/kategori/{slug}', [CategoryController::class, 'show'])->name('category.show');

Route::view('/tentang', 'layout.frontend.about')->name('about');
Route::view('/kontak', 'layout.frontend.contact')->name('contact');
