<?php

use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\ProductVariantController as AdminVariantController;
use App\Http\Controllers\Admin\ShippingRateController as AdminShippingRateController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\TrackingController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/tentang-kami', [PageController::class, 'about'])->name('pages.about');

Route::get('/produk', [ProductController::class, 'index'])->name('products.index');
Route::get('/produk/{product:slug}', [ProductController::class, 'show'])->name('products.show');

Route::get('/keranjang', [CartController::class, 'index'])->name('cart.index');
Route::post('/keranjang', [CartController::class, 'store'])->name('cart.store');
Route::patch('/keranjang/{variant}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/keranjang/{variant}', [CartController::class, 'destroy'])->name('cart.destroy');

Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
Route::post('/checkout', [CheckoutController::class, 'store'])->middleware('throttle:6,1')->name('checkout.store');
Route::post('/checkout/ongkir', [CheckoutController::class, 'shipping'])->middleware('throttle:60,1')->name('checkout.shipping');

Route::get('/pesanan/berhasil/{order:tracking_token}', [OrderController::class, 'success'])->name('orders.success');
Route::post('/pesanan/{order:tracking_token}/bayar', [PaymentController::class, 'token'])->middleware('throttle:10,1')->name('orders.pay');
Route::post('/pesanan/{order:tracking_token}/sinkron', [PaymentController::class, 'sync'])->middleware('throttle:20,1')->name('orders.sync');

Route::get('/lacak', [TrackingController::class, 'index'])->name('tracking.index');
Route::post('/lacak', [TrackingController::class, 'lookup'])->middleware('throttle:10,1')->name('tracking.lookup');
Route::get('/lacak/{order:tracking_token}', [TrackingController::class, 'show'])->name('tracking.show');

// Webhook dari Midtrans (dikecualikan dari CSRF di bootstrap/app.php)
Route::post('/midtrans/notifikasi', [PaymentController::class, 'webhook'])->name('midtrans.notification');

// Admin. Rute bernama "login" dipakai otomatis oleh middleware auth untuk mengalihkan tamu.
Route::get('/admin/login', [AdminAuthController::class, 'showLogin'])->name('login');
Route::post('/admin/login', [AdminAuthController::class, 'login'])->middleware('throttle:6,1')->name('admin.login.submit');

Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
    Route::get('/', fn() => redirect()->route('admin.dashboard'))->name('home');
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');

    // Pesanan
    Route::get('/pesanan', [AdminOrderController::class, 'index'])->name('orders.index');
    Route::get('/pesanan/{order}', [AdminOrderController::class, 'show'])->name('orders.show');
    Route::post('/pesanan/{order}/proses', [AdminOrderController::class, 'process'])->name('orders.process');
    Route::post('/pesanan/{order}/resi', [AdminOrderController::class, 'ship'])->name('orders.ship');
    Route::post('/pesanan/{order}/selesai', [AdminOrderController::class, 'complete'])->name('orders.complete');
    Route::post('/pesanan/{order}/catatan', [AdminOrderController::class, 'note'])->name('orders.note');
    Route::post('/pesanan/{order}/batal', [AdminOrderController::class, 'cancel'])->name('orders.cancel');

    // Produk dan varian
    Route::get('/produk', [AdminProductController::class, 'index'])->name('products.index');
    Route::get('/produk/tambah', [AdminProductController::class, 'create'])->name('products.create');
    Route::post('/produk', [AdminProductController::class, 'store'])->name('products.store');
    Route::get('/produk/{product}/ubah', [AdminProductController::class, 'edit'])->name('products.edit');
    Route::put('/produk/{product}', [AdminProductController::class, 'update'])->name('products.update');
    Route::post('/produk/{product}/hapus', [AdminProductController::class, 'destroy'])->name('products.destroy');

    Route::post('/produk/{product}/varian', [AdminVariantController::class, 'store'])->name('variants.store');
    Route::put('/produk/{product}/varian/{variant}', [AdminVariantController::class, 'update'])->name('variants.update');
    Route::post('/produk/{product}/varian/{variant}/hapus', [AdminVariantController::class, 'destroy'])->name('variants.destroy');

    // Tarif pengiriman
    Route::get('/tarif-pengiriman', [AdminShippingRateController::class, 'index'])->name('shipping.index');
    Route::put('/tarif-pengiriman', [AdminShippingRateController::class, 'update'])->name('shipping.update');
});
