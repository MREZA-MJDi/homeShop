<?php

use App\Http\Controllers\Storefront\CatalogController;
use App\Http\Controllers\Storefront\HomeController;
use App\Http\Controllers\Storefront\ProductController;
use Illuminate\Support\Facades\Route;

// The storefront homepage is the root URL on every host: localhost and production domain.
Route::get('/', HomeController::class)->name('home');

// Product discovery. Search has one canonical URL: /search?q=...
Route::get('/shop', [CatalogController::class, 'shop'])->name('shop.index');
Route::get('/search', [CatalogController::class, 'search'])->name('search');
Route::get('/categories', [CatalogController::class, 'categories'])->name('categories.index');
Route::get('/categories/{slug}', [CatalogController::class, 'category'])->name('categories.show');
Route::get('/offers', [CatalogController::class, 'offers'])->name('offers');

Route::get('/products/{slug}', [ProductController::class, 'show'])->name('products.show');
Route::post('/products/{slug}/reviews', [ProductController::class, 'review'])
    ->middleware('auth')
    ->name('products.reviews.store');
