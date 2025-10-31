<?php

use App\Http\Controllers\Web\AuthController;
use App\Http\Controllers\Web\BlogCategoryController;
use App\Http\Controllers\Web\BlogController;
use App\Http\Controllers\Web\CityController;
use App\Http\Controllers\Web\DashboardController;
use App\Http\Controllers\Web\PharmaceuticalCategoryController;
use App\Http\Controllers\Web\PharmaceuticalController;
use App\Http\Controllers\Web\PharmacyController;
use App\Http\Controllers\Web\SettingController;
use App\Http\Controllers\Web\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Authentication Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    
    Route::get('/forgot-password', [AuthController::class, 'showForgotPasswordForm'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'sendResetLinkEmail'])->name('password.email');
    
    Route::get('/reset-password/{token}', [AuthController::class, 'showResetPasswordForm'])->name('password.reset');
    Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');
});

// Logout (accessible when authenticated)
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

// Dashboard Routes (protected)
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Pharmaceutical Categories
    Route::resource('pharmaceutical-categories', PharmaceuticalCategoryController::class);
    Route::get('/pharmaceutical-categories/{pharmaceuticalCategory}/delete', [PharmaceuticalCategoryController::class, 'destroy'])->name('pharmaceutical-categories.destroy');
    Route::get('/api/pharmaceutical-categories/data', [PharmaceuticalCategoryController::class, 'data'])->name('pharmaceutical-categories.data');
    
    // Pharmaceuticals
    Route::resource('pharmaceuticals', PharmaceuticalController::class);
    Route::get('/pharmaceuticals/{pharmaceutical}/delete', [PharmaceuticalController::class, 'destroy'])->name('pharmaceuticals.destroy');
    Route::get('/api/pharmaceuticals/data', [PharmaceuticalController::class, 'data'])->name('pharmaceuticals.data');
    
    // Cities
    Route::resource('cities', CityController::class);
    Route::get('/cities/{city}/delete', [CityController::class, 'destroy'])->name('cities.destroy');
    Route::get('/api/cities/data', [CityController::class, 'data'])->name('cities.data');
    
    // Pharmacies
    Route::resource('pharmacies', PharmacyController::class);
    Route::get('/pharmacies/{pharmacy}/delete', [PharmacyController::class, 'destroy'])->name('pharmacies.destroy');
    Route::get('/api/pharmacies/data', [PharmacyController::class, 'data'])->name('pharmacies.data');
    
    // Blog Categories
    Route::resource('blog-categories', BlogCategoryController::class);
    Route::get('/blog-categories/{blogCategory}/delete', [BlogCategoryController::class, 'destroy'])->name('blog-categories.destroy');
    Route::get('/api/blog-categories/data', [BlogCategoryController::class, 'data'])->name('blog-categories.data');
    
    // Blogs
    Route::resource('blogs', BlogController::class);
    Route::get('/blogs/{blog}/delete', [BlogController::class, 'destroy'])->name('blogs.destroy');
    Route::get('/api/blogs/data', [BlogController::class, 'data'])->name('blogs.data');
    
    // Users (Admin only - protected in controller)
    Route::resource('users', UserController::class);
    
    // Settings (Admin only)
    Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
    Route::put('/settings', [SettingController::class, 'update'])->name('settings.update');
});
