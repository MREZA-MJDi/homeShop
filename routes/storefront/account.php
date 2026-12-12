<?php

use App\Http\Controllers\Storefront\AccountController;
use App\Http\Controllers\Storefront\AddressController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->group(function (): void {
    Route::get('/account', [AccountController::class, 'index'])->name('account.index');
    Route::get('/account/orders', [AccountController::class, 'orders'])->name('account.orders.index');
    Route::get('/account/orders/{orderId}', [AccountController::class, 'order'])
        ->whereNumber('orderId')
        ->name('account.orders.show');

    Route::get('/account/profile', [AccountController::class, 'editProfile'])->name('account.profile.edit');
    Route::put('/account/profile', [AccountController::class, 'updateProfile'])->name('account.profile.update');

    Route::get('/account/addresses', [AddressController::class, 'index'])->name('account.addresses.index');
    Route::get('/account/addresses/create', [AddressController::class, 'create'])->name('account.addresses.create');
    Route::post('/account/addresses', [AddressController::class, 'store'])->name('account.addresses.store');
    Route::get('/account/addresses/{addressId}/edit', [AddressController::class, 'edit'])
        ->whereNumber('addressId')
        ->name('account.addresses.edit');
    Route::put('/account/addresses/{addressId}', [AddressController::class, 'update'])
        ->whereNumber('addressId')
        ->name('account.addresses.update');
    Route::delete('/account/addresses/{addressId}', [AddressController::class, 'destroy'])
        ->whereNumber('addressId')
        ->name('account.addresses.destroy');
});
