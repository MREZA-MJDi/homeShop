<?php

use App\Http\Controllers\Storefront\AuthController;
use Illuminate\Support\Facades\Route;

// Keep Laravel's conventional names for Authenticate middleware and password notifications.
Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:8,1')->name('login.store');

    Route::get('/register', [AuthController::class, 'registerForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:5,1')->name('register.store');

    Route::get('/password/forgot', [AuthController::class, 'forgotForm'])->name('password.request');
    Route::post('/password/email', [AuthController::class, 'sendResetLink'])->middleware('throttle:5,1')->name('password.email');
    Route::get('/password/reset/{token}', [AuthController::class, 'resetForm'])->name('password.reset');
    Route::post('/password/reset', [AuthController::class, 'resetPassword'])->middleware('throttle:5,1')->name('password.update');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');
