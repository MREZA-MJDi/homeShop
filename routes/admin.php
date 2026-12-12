<?php

use App\\Http\\Controllers\\Admin\\CallbackRequestController;
use App\\Http\\Controllers\\Admin\\DashboardController;
use App\\Http\\Controllers\\Admin\\MarketingSectionController;
use Illuminate\\Support\\Facades\\Route;

/*
|--------------------------------------------------------------------------
| RezHome administration
|--------------------------------------------------------------------------
|
| Every administrative endpoint is authenticated and then checked against
| the server-side store-admin allow-list by the store.admin middleware.
| Keep public/customer routes out of this file.
|
*/

Route::middleware(['auth', 'store.admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function (): void {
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
