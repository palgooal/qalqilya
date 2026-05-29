<?php

/*
|--------------------------------------------------------------------------
| Web Routes — routes/web.php
|--------------------------------------------------------------------------
| الصفحات العامة فقط (Guest + Authenticated Users)
| لوحة Owner  → routes/owner.php  (prefix: /dashboard)
| لوحة Admin  → routes/admin.php  (prefix: /admin)
| API         → routes/api.php    (prefix: /api/v1)
*/

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Public\HomeController;
use App\Http\Controllers\Public\BusinessController;
use App\Http\Controllers\Public\CategoryController;
use App\Http\Controllers\Public\JobController;
use App\Http\Controllers\Public\SearchController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Auth\PasswordResetController;

// ──────────────────────────────────────────────
// الصفحة الرئيسية
// ──────────────────────────────────────────────
Route::get('/', [HomeController::class, 'index'])->name('home');

// ──────────────────────────────────────────────
// المتاجر
// ──────────────────────────────────────────────
Route::prefix('stores')->name('businesses.')->group(function () {
    Route::get('/',         [BusinessController::class, 'index'])->name('index');
    Route::get('/create',   [BusinessController::class, 'create'])->name('create');
    Route::post('/',        [BusinessController::class, 'store'])->name('store');
    Route::get('/{slug}',   [BusinessController::class, 'show'])->name('show');

    // التقييمات (تتطلب تسجيل دخول)
    Route::middleware('auth')->group(function () {
        Route::post('/{slug}/reviews',        fn() => back())->name('reviews.store');
        Route::post('/{slug}/reviews/{id}/reply',  fn() => back())->name('reviews.reply');
        Route::post('/{slug}/reviews/{id}/report', fn() => back())->name('reviews.report');
        Route::post('/{slug}/favorite',       fn() => back())->name('favorite');
    });
});

// ──────────────────────────────────────────────
// التصنيفات
// ──────────────────────────────────────────────
Route::prefix('category')->name('categories.')->group(function () {
    Route::get('/{slug}', [CategoryController::class, 'show'])->name('show');
});

// ──────────────────────────────────────────────
// الوظائف
// ──────────────────────────────────────────────
Route::prefix('jobs')->name('jobs.')->group(function () {
    Route::get('/',       [JobController::class, 'index'])->name('index');
    Route::get('/{id}',   [JobController::class, 'show'])->name('show');
    Route::post('/{id}/apply', [JobController::class, 'apply'])->name('apply');
});

// ──────────────────────────────────────────────
// البحث
// ──────────────────────────────────────────────
Route::get('/search', [SearchController::class, 'index'])->name('search');

// ──────────────────────────────────────────────
// Auth — للزوار فقط (guest)
// ──────────────────────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/login',             [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login',            [AuthController::class, 'login']);
    Route::get('/register',          [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register',         [AuthController::class, 'register']);

    // كلمة المرور
    Route::get('/forgot-password',   [PasswordResetController::class, 'showForgot'])->name('password.request');
    Route::post('/forgot-password',  [PasswordResetController::class, 'sendResetLink'])->name('password.email');
    Route::get('/reset-password/{token}', [PasswordResetController::class, 'showReset'])->name('password.reset');
    Route::post('/reset-password',   [PasswordResetController::class, 'reset'])->name('password.store');
});

// تسجيل الخروج — للمستخدمين فقط
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// ملف المستخدم الشخصي
Route::get('/profile', fn() => view('profile.edit'))
    ->middleware('auth')
    ->name('profile.edit');

// ──────────────────────────────────────────────
// Placeholder routes (تُزال بعد بناء Controllers)
// ──────────────────────────────────────────────
Route::get('/owner/dashboard', fn() => 'Owner Dashboard — قريباً')->name('owner.dashboard');
Route::get('/admin',           fn() => 'Admin Dashboard — قريباً')->name('admin.dashboard');
