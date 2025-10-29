<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\PasswordResetController;
use Illuminate\Support\Facades\Route;

// Public routes (no authentication required)
Route::prefix('public')->group(function () {
    // Authentication routes
    Route::post('/auth/register', [AuthController::class, 'register']);
    Route::post('/auth/login', [AuthController::class, 'login']);
    
    // Password reset routes
    Route::post('/auth/forgot-password', [PasswordResetController::class, 'sendResetLink']);
    Route::post('/auth/reset-password', [PasswordResetController::class, 'reset']);
});

// Dashboard routes (authentication required)
Route::prefix('dashboard')->middleware('auth:sanctum')->group(function () {
    // Auth routes
    Route::post('/auth/logout', [AuthController::class, 'logout']);
    Route::get('/auth/me', [AuthController::class, 'me']);
    
    // Password management
    Route::post('/auth/change-password', [PasswordResetController::class, 'changePassword']);
    
    // Protected routes will be added here
    // Example: Route::apiResource('pharmaceuticals', PharmaceuticalController::class);
});

