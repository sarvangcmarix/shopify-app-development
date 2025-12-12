<?php

use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ShopifyController;

Route::get('/', [ShopifyController::class, 'home']);

Route::get('/install', [ShopifyController::class, 'install']);
Route::get('/auth/callback', [ShopifyController::class, 'callback']);

// Shopify app pages
Route::get('/products', [ProductController::class, 'getProducts'])->name('products.index');

