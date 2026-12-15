<?php

use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\GalleryController as AdminGalleryController;
use App\Http\Controllers\Admin\GuideController as AdminGuideController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\TariffController as AdminTariffController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\StorefrontController;
use Illuminate\Support\Facades\Route;

Route::get('/', [StorefrontController::class, 'home'])->name('home');
Route::get('/katalog', [StorefrontController::class, 'catalog'])->name('catalog.index');
Route::get('/produk/{slug}', [StorefrontController::class, 'showProduct'])->name('products.show');
Route::get('/galeri', [StorefrontController::class, 'gallery'])->name('gallery.index');
Route::get('/panduan-desain', [StorefrontController::class, 'guide'])->name('guide.index');
Route::get('/hubungi-kami', [StorefrontController::class, 'contact'])->name('contact.index');

Route::get('/pesan', [OrderController::class, 'create'])->name('orders.create');
Route::post('/pesan', [OrderController::class, 'store'])->name('orders.store');
Route::get('/pesan/konfirmasi/{kode}', [OrderController::class, 'confirmation'])->name('orders.confirmation');

Route::prefix('admin')->name('admin.')->group(function (): void {
    Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'login'])->name('login.store');

    Route::middleware('admin.auth')->group(function (): void {
        Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');

        Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');
        Route::post('/demo/reset', [AdminDashboardController::class, 'resetDemo'])->name('demo.reset');

        Route::get('/pesanan', [AdminOrderController::class, 'index'])->name('orders.index');
        Route::post('/pesanan/{kode}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.status');

        Route::get('/produk', [AdminProductController::class, 'index'])->name('products.index');
        Route::post('/produk', [AdminProductController::class, 'store'])->name('products.store');
        Route::put('/produk/{id}', [AdminProductController::class, 'update'])->name('products.update');
        Route::patch('/produk/{id}/status', [AdminProductController::class, 'toggleStatus'])->name('products.toggle');
        Route::delete('/produk/{id}', [AdminProductController::class, 'destroy'])->name('products.destroy');

        Route::get('/tarif', [AdminTariffController::class, 'index'])->name('tariffs.index');
        Route::patch('/tarif/{variationId}', [AdminTariffController::class, 'update'])->name('tariffs.update');

        Route::get('/galeri', [AdminGalleryController::class, 'index'])->name('gallery.index');
        Route::post('/galeri', [AdminGalleryController::class, 'store'])->name('gallery.store');
        Route::put('/galeri/{id}', [AdminGalleryController::class, 'update'])->name('gallery.update');
        Route::delete('/galeri/{id}', [AdminGalleryController::class, 'destroy'])->name('gallery.destroy');

        Route::get('/panduan', [AdminGuideController::class, 'index'])->name('guides.index');
        Route::post('/panduan', [AdminGuideController::class, 'store'])->name('guides.store');
        Route::put('/panduan/{id}', [AdminGuideController::class, 'update'])->name('guides.update');
        Route::delete('/panduan/{id}', [AdminGuideController::class, 'destroy'])->name('guides.destroy');
    });
});
