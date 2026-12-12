<?php

use App\Http\Controllers\Admin\CallbackRequestController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\MarketingSectionController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\ProductController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'store.admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function (): void {
        Route::get('/', DashboardController::class)->name('dashboard');
        Route::resource('products', ProductController::class)->except(['show']);
        Route::resource('categories', CategoryController::class)->except(['show']);

        Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
        Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
        Route::patch('/orders/{order}', [OrderController::class, 'update'])->name('orders.update');

        Route::get('/marketing/sections', [MarketingSectionController::class, 'index'])->name('marketing.sections.index');
        Route::patch('/marketing/sections/{section}', [MarketingSectionController::class, 'update'])->name('marketing.sections.update');
        Route::get('/callback-requests', [CallbackRequestController::class, 'index'])->name('callbacks.index');
        Route::patch('/callback-requests/{callbackRequest}', [CallbackRequestController::class, 'update'])->name('callbacks.update');
    });
