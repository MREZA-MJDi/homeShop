<?php

use App\\Http\\Controllers\\Storefront\\BlogController;
use App\\Http\\Controllers\\Storefront\\CallbackController;
use App\\Http\\Controllers\\Storefront\\ContactController;
use App\\Http\\Controllers\\Storefront\\ContentController;
use App\\Http\\Controllers\\Storefront\\NewsletterController;
use Illuminate\\Support\\Facades\\Route;

Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/{slug}', [BlogController::class, 'show'])->name('blog.show');

Route::get('/contact', [ContactController::class, 'show'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('contact.store');
Route::post('/callback-requests', [CallbackController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('callback.store');
Route::post('/newsletter', [NewsletterController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('newsletter.store');

Route::get('/about', [ContentController::class, 'about'])->name('pages.about');
Route::get('/shipping', [ContentController::class, 'shipping'])->name('pages.shipping');
Route::get('/returns', [ContentController::class, 'returns'])->name('pages.returns');
Route::get('/faq', [ContentController::class, 'faq'])->name('pages.faq');
Route::get('/terms', [ContentController::class, 'terms'])->name('pages.terms');
Route::get('/privacy', [ContentController::class, 'privacy'])->name('pages.privacy');
