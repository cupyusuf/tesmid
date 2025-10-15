<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\TransactionController;

// Halaman utama - Daftar produk
Route::get('/', [ProductController::class, 'index']);

// Halaman checkout produk
Route::get('/checkout/{id}', [ProductController::class, 'checkout']);

// API endpoint untuk proses checkout
Route::post('/checkout', [PaymentController::class, 'checkout']);

// Webhook Midtrans
Route::post('/midtrans/webhook', [PaymentController::class, 'handleWebhook']);

// Halaman success dan pending payment
Route::get('/payment/success', function () {
    return view('payment.success');
});

Route::get('/payment/pending', function () {
    return view('payment.pending');
});

// Riwayat transaksi
Route::get('/transactions', [TransactionController::class, 'index']);
Route::get('/transactions/{id}', [TransactionController::class, 'show']);