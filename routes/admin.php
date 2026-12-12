<?php
use App\Http\Controllers\Admin\BlogPostController;
use App\Http\Controllers\Admin\BrandController;
use App\Http\Controllers\Admin\CallbackRequestController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\MarketingSectionController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\StorePageController;
use Illuminate\Support\Facades\Route;
Route::middleware(['auth', 'store.admin'])->prefix('admin')->name('admin.')->group(function (): void {
    Route::get('/', DashboardController::class)->name('dashboard');
    Route::resource('products', ProductController::class)->except(['show']);
    Route::resource('categories', CategoryController::class)->except(['show']);
    Route::resource('brands', BrandController::class)->except(['show']);
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::patch('/orders/{order}', [OrderController::class, 'update'])->name('orders.update');
    Route::get('/customers', [CustomerController::class, 'index'])->name('customers.index');
    Route::get('/customers/{customer}', [CustomerController::class, 'show'])->name('customers.show');
    Route::resource('blog', BlogPostController::class)->except(['show'])->parameters(['blog' => 'post']);
    Route::resource('pages', StorePageController::class)->except(['show']);
    Route::get('/marketing/sections', [MarketingSectionController::class, 'index'])->name('marketing.sections.index');
    Route::patch('/marketing/sections/{section}', [MarketingSectionController::class, 'update'])->name('marketing.sections.update');
    Route::get('/callback-requests', [CallbackRequestController::class, 'index'])->name('callbacks.index');
    Route::patch('/callback-requests/{callbackRequest}', [CallbackRequestController::class, 'update'])->name('callbacks.update');
});
