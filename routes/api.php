<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\Dashboard\CityController;
use App\Http\Controllers\Dashboard\PharmaceuticalCategoryController;
use App\Http\Controllers\Dashboard\PharmaceuticalController;
use App\Http\Controllers\Dashboard\PharmacyController;
use App\Http\Controllers\Dashboard\PharmacyReviewController;
use App\Http\Controllers\PasswordResetController;
use App\Http\Controllers\Dashboard\BlogCategoryController;
use App\Http\Controllers\Dashboard\BlogController;
use App\Http\Controllers\Public\BlogApiController;
use App\Http\Controllers\Public\BlogCategoryApiController;
use App\Http\Controllers\Public\PharmaceuticalApiController;
use App\Http\Controllers\Public\PharmaceuticalCategoryApiController;
use App\Http\Controllers\Public\PharmacyApiController;
use Illuminate\Support\Facades\Route;

// Public routes (no authentication required)
Route::prefix('public')->group(function () {
    // Authentication routes
    Route::post('/auth/register', [AuthController::class, 'register']);
    Route::post('/auth/login', [AuthController::class, 'login']);
    
    // Password reset routes
    Route::post('/auth/forgot-password', [PasswordResetController::class, 'sendResetLink']);
    Route::post('/auth/reset-password', [PasswordResetController::class, 'reset']);
    
    // Pharmaceutical Categories (public access)
    Route::get('/pharmaceutical-categories', [PharmaceuticalCategoryApiController::class, 'index']);
    Route::get('/pharmaceutical-categories/{pharmaceuticalCategory}', [PharmaceuticalCategoryApiController::class, 'show']);
    
    // Pharmaceuticals (public access)
    Route::get('/pharmaceuticals', [PharmaceuticalApiController::class, 'index']);
    Route::get('/pharmaceuticals/{pharmaceutical}', [PharmaceuticalApiController::class, 'show']);
    
    // Pharmacies (public access)
    Route::get('/pharmacies', [PharmacyApiController::class, 'index']);
    Route::get('/pharmacies/{pharmacy}', [PharmacyApiController::class, 'show']);
    Route::post('/pharmacies/{pharmacy}/reviews', [PharmacyApiController::class, 'submitReview']);
    
    // Blog Categories (public access)
    Route::get('/blog-categories', [BlogCategoryApiController::class, 'index']);
    Route::get('/blog-categories/{blogCategory}', [BlogCategoryApiController::class, 'show']);
    
    // Blogs (public access)
    Route::get('/blogs', [BlogApiController::class, 'index']);
    Route::get('/blogs/{blog}', [BlogApiController::class, 'show']);
});

// Dashboard routes (authentication required)
Route::prefix('dashboard')->middleware('auth:sanctum')->group(function () {
    // Auth routes
    Route::post('/auth/logout', [AuthController::class, 'logout']);
    Route::get('/auth/me', [AuthController::class, 'me']);
    
    // Password management
    Route::post('/auth/change-password', [PasswordResetController::class, 'changePassword']);
    
    // Pharmaceutical Categories (with permission checks)
    Route::middleware('permission:read pharmaceutical-categories')->group(function () {
        Route::get('/pharmaceutical-categories', [PharmaceuticalCategoryController::class, 'index']);
        Route::get('/pharmaceutical-categories/{pharmaceuticalCategory}', [PharmaceuticalCategoryController::class, 'show']);
    });
    
    Route::middleware('permission:create pharmaceutical-categories')->group(function () {
        Route::post('/pharmaceutical-categories', [PharmaceuticalCategoryController::class, 'store']);
    });
    
    Route::middleware('permission:update pharmaceutical-categories')->group(function () {
        Route::put('/pharmaceutical-categories/{pharmaceuticalCategory}', [PharmaceuticalCategoryController::class, 'update']);
    });
    
    Route::middleware('permission:delete pharmaceutical-categories')->group(function () {
        Route::delete('/pharmaceutical-categories/{pharmaceuticalCategory}', [PharmaceuticalCategoryController::class, 'destroy']);
    });
    
    // Pharmaceuticals (with permission checks)
    Route::middleware('permission:read pharmaceuticals')->group(function () {
        Route::get('/pharmaceuticals', [PharmaceuticalController::class, 'index']);
        Route::get('/pharmaceuticals/{pharmaceutical}', [PharmaceuticalController::class, 'show']);
    });
    
    Route::middleware('permission:create pharmaceuticals')->group(function () {
        Route::post('/pharmaceuticals', [PharmaceuticalController::class, 'store']);
    });
    
    Route::middleware('permission:update pharmaceuticals')->group(function () {
        Route::put('/pharmaceuticals/{pharmaceutical}', [PharmaceuticalController::class, 'update']);
    });
    
    Route::middleware('permission:delete pharmaceuticals')->group(function () {
        Route::delete('/pharmaceuticals/{pharmaceutical}', [PharmaceuticalController::class, 'destroy']);
    });
    
    // Cities (with permission checks)
    Route::middleware('permission:read cities')->group(function () {
        Route::get('/cities', [CityController::class, 'index']);
        Route::get('/cities/{city}', [CityController::class, 'show']);
    });
    
    Route::middleware('permission:create cities')->group(function () {
        Route::post('/cities', [CityController::class, 'store']);
    });
    
    Route::middleware('permission:update cities')->group(function () {
        Route::put('/cities/{city}', [CityController::class, 'update']);
    });
    
    Route::middleware('permission:delete cities')->group(function () {
        Route::delete('/cities/{city}', [CityController::class, 'destroy']);
    });
    
    // Pharmacies (with permission checks)
    Route::middleware('permission:read pharmacies')->group(function () {
        Route::get('/pharmacies', [PharmacyController::class, 'index']);
        Route::get('/pharmacies/{pharmacy}', [PharmacyController::class, 'show']);
    });
    
    Route::middleware('permission:create pharmacies')->group(function () {
        Route::post('/pharmacies', [PharmacyController::class, 'store']);
    });
    
    Route::middleware('permission:update pharmacies')->group(function () {
        Route::put('/pharmacies/{pharmacy}', [PharmacyController::class, 'update']);
    });
    
    Route::middleware('permission:delete pharmacies')->group(function () {
        Route::delete('/pharmacies/{pharmacy}', [PharmacyController::class, 'destroy']);
    });
    
    // Pharmacy Reviews (with permission checks)
    Route::middleware('permission:read pharmacy-reviews')->group(function () {
        Route::get('/pharmacy-reviews', [PharmacyReviewController::class, 'index']);
    });
    
    Route::middleware('permission:update pharmacy-reviews')->group(function () {
        Route::post('/pharmacy-reviews/{review}/approve', [PharmacyReviewController::class, 'approve']);
        Route::post('/pharmacy-reviews/{review}/reject', [PharmacyReviewController::class, 'reject']);
    });
    
    Route::middleware('permission:delete pharmacy-reviews')->group(function () {
        Route::delete('/pharmacy-reviews/{review}', [PharmacyReviewController::class, 'destroy']);
    });
    
    // Blog Categories (with permission checks)
    Route::middleware('permission:read blog-categories')->group(function () {
        Route::get('/blog-categories', [BlogCategoryController::class, 'index']);
        Route::get('/blog-categories/{blogCategory}', [BlogCategoryController::class, 'show']);
    });
    
    Route::middleware('permission:create blog-categories')->group(function () {
        Route::post('/blog-categories', [BlogCategoryController::class, 'store']);
    });
    
    Route::middleware('permission:update blog-categories')->group(function () {
        Route::put('/blog-categories/{blogCategory}', [BlogCategoryController::class, 'update']);
    });
    
    Route::middleware('permission:delete blog-categories')->group(function () {
        Route::delete('/blog-categories/{blogCategory}', [BlogCategoryController::class, 'destroy']);
    });
    
    // Blogs (with permission checks)
    Route::middleware('permission:read blogs')->group(function () {
        Route::get('/blogs', [BlogController::class, 'index']);
        Route::get('/blogs/{blog}', [BlogController::class, 'show']);
    });
    
    Route::middleware('permission:create blogs')->group(function () {
        Route::post('/blogs', [BlogController::class, 'store']);
    });
    
    Route::middleware('permission:update blogs')->group(function () {
        Route::put('/blogs/{blog}', [BlogController::class, 'update']);
    });
    
    Route::middleware('permission:delete blogs')->group(function () {
        Route::delete('/blogs/{blog}', [BlogController::class, 'destroy']);
    });
});

