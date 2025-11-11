<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\PasswordController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::middleware('limiter:5,1')->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/forgot-password', [PasswordController::class, 'sendOtp']);
    Route::post('/verify-otp', [PasswordController::class, 'verifyOtp']);
    Route::post('/reset-password', [PasswordController::class, 'resetPassword']);

    // ======================= Authenticated routes=======================================
    Route::middleware(['auth:sanctum'])->group(function () {
        Route::delete('logout', [AuthController::class, 'logout']);
        Route::get('/users', [AuthController::class, 'show']);
    });
});



