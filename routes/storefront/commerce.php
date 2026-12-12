<?php

use App\Http\Controllers\Storefront\CartController;
use App\Http\Controllers\Storefront\CheckoutController;
use App\Http\Controllers\Storefront\CompareController;
use App\Http\Controllers\Storefront\WishlistController;
use Illuminate\Support\Facades\Route;

// Cart works for guests and authenticated customers (session-backed).
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/items', [CartController::class, 'store'])
    ->middleware('throttle:30,1')
    ->name('cart.items.store');
Route::patch('/cart/items/{itemId}', [CartController::class, 'update'])
    ->where('itemId', '[A-Za-z0-9:_-]+')
    ->name('cart.items.update');
Route::delete('/cart/items/{itemId}', [CartController::class, 'destroy'])
    ->where('itemId', '[A-Za-z0-9:_-]+')
    ->name('cart.items.destroy');
Route::post('/cart/coupon', [CartController::class, 'coupon'])
    ->middleware('throttle:10,1')
    ->name('cart.coupon');

// Wishlist and compare remain available without requiring an account.
Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist.index');
Route::post('/wishlist/items', [WishlistController::class, 'store'])->name('wishlist.items.store');
Route::delete('/wishlist/items/{productId}', [WishlistController::class, 'destroy'])
    ->whereNumber('productId')
    ->name('wishlist.items.destroy');

Route::get('/compare', [CompareController::class, 'index'])->name('compare.index');
Route::post('/compare/items', [CompareController::class, 'store'])->name('compare.items.store');
Route::delete('/compare/items/{productId}', [CompareController::class, 'destroy'])
    ->whereNumber('productId')
    ->name('compare.items.destroy');

// Checkout can be guest or authenticated. Totals and stock are recalculated server-side.
Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
Route::post('/checkout', [CheckoutController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('checkout.store');
Route::get('/checkout/success/{orderNumber}', [CheckoutController::class, 'success'])
    ->name('checkout.success');
