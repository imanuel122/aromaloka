<?php

use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\TrackingController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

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
