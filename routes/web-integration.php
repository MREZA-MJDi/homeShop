<?php
// Integration snippet: append these declarations to routes/web.php; preserve the existing storefront include.
use App\Http\Controllers\Admin\CallbackRequestController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\MarketingSectionController;
use App\Http\Controllers\Storefront\CallbackController;
use Illuminate\Support\Facades\Route;

// Public callback form endpoint.
Route::post('/callback-requests', [CallbackController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('storefront.callback.store');

// Admin pages require a signed-in user; each controller additionally checks
// the STORE_ADMIN_EMAILS allow-list and returns 403 for non-admin accounts.
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function (): void {
    Route::get('/', DashboardController::class)->name('dashboard');
    Route::get('/marketing/sections', [MarketingSectionController::class, 'index'])->name('marketing.sections.index');
    Route::patch('/marketing/sections/{section}', [MarketingSectionController::class, 'update'])->name('marketing.sections.update');
    Route::get('/callback-requests', [CallbackRequestController::class, 'index'])->name('callbacks.index');
    Route::patch('/callback-requests/{callbackRequest}', [CallbackRequestController::class, 'update'])->name('callbacks.update');
});
