<?php

use App\Http\Controllers\OrderController;
use Illuminate\Support\Facades\Route;

Route::get('/', [OrderController::class, 'index'])->name('orders.index');
Route::get('orders/import', [OrderController::class, 'create'])->name('orders.create');
Route::post('orders/import', [OrderController::class, 'store'])->name('orders.store');