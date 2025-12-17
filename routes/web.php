<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\TestimonialController;



Route::get('/', [HomeController::class, 'index'])->name('home');

// Pesanan
Route::get('/pesan', [OrderController::class, 'create'])->name('order.create');
Route::post('/pesan', [OrderController::class, 'store'])->name('order.store');
Route::post('/testimoni', [TestimonialController::class, 'store'])->name('testimoni.store');


