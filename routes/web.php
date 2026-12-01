<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CartController;

Route::get('/', function () {
    return view('home');
});

Route::get('/products', function () {
    return view('products');
});

Route::get('/cart', [CartController::class, 'index']);

Route::post('/cart/add/{id}', [CartController::class, 'add'])
    ->name('cart.add');
