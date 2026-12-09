<?php

use App\Http\Controllers\Karsilastirma\OrderControllerWithoutPattern;
use App\Http\Controllers\OrderController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/orders');

Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');

// Karşılaştırma amaçlı: pattern'siz sürüm (formun action adresini /orders-naive yaparak test edin)
Route::post('/orders-naive', [OrderControllerWithoutPattern::class, 'store'])->name('orders.naive');
