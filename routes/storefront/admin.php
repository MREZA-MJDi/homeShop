<?php

use App\Http\Controllers\Admin\CallbackRequestController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\MarketingSectionController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Store admin
|--------------------------------------------------------------------------
| Authentication is shared with the storefront. Each controller also checks
| the STORE_ADMIN_EMAILS allow-list through AuthorizesStoreAdmin.
*/

Route::middleware('auth')->prefix('admin')->name('admin.')->group(function (): void {
    Route::get('/', DashboardController::class)->name('dashboard');

    Route::get('/marketing/sections', [MarketingSectionController::class, 'index'])
        ->name('marketing.sections.index');
    Route::patch('/marketing/sections/{section}', [MarketingSectionController::class, 'update'])
        ->name('marketing.sections.update');

    Route::get('/callback-requests', [CallbackRequestController::class, 'index'])
        ->name('callbacks.index');
    Route::patch('/callback-requests/{callbackRequest}', [CallbackRequestController::class, 'update'])
        ->name('callbacks.update');
});
