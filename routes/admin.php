<?php

/*
|--------------------------------------------------------------------------
| Admin Routes — routes/admin.php
|--------------------------------------------------------------------------
| Prefix     : /admin
| Middleware  : auth + role:super_admin|city_admin
*/

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\BusinessController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ReviewController;
use App\Http\Controllers\Admin\ReportController;

Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'role:super_admin|city_admin'])
    ->group(function () {

        // ── Dashboard ──
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        // ── المتاجر ──
        Route::prefix('businesses')->name('businesses.')->group(function () {
            Route::get('/',                  [BusinessController::class, 'index'])->name('index');
            Route::get('/pending',           [BusinessController::class, 'pending'])->name('pending');
            Route::get('/{id}',              [BusinessController::class, 'show'])->name('show');
            Route::patch('/{id}/approve',    [BusinessController::class, 'approve'])->name('approve');
            Route::patch('/{id}/reject',     [BusinessController::class, 'reject'])->name('reject');
            Route::patch('/{id}/suspend',    [BusinessController::class, 'suspend'])->name('suspend');
            Route::patch('/{id}/feature',    [BusinessController::class, 'toggleFeatured'])->name('feature');
            Route::delete('/{id}',           [BusinessController::class, 'destroy'])->name('destroy');
        });

        // ── المستخدمون ──
        Route::prefix('users')->name('users.')->group(function () {
            Route::get('/',                  [UserController::class, 'index'])->name('index');
            Route::get('/{id}',              [UserController::class, 'show'])->name('show');
            Route::patch('/{id}/role',       [UserController::class, 'updateRole'])->name('role');
            Route::patch('/{id}/status',     [UserController::class, 'updateStatus'])->name('status');
            Route::delete('/{id}',           [UserController::class, 'destroy'])->name('destroy');
        });

        // ── التصنيفات ──
        Route::prefix('categories')->name('categories.')->group(function () {
            Route::get('/',                  [CategoryController::class, 'index'])->name('index');
            Route::post('/',                 [CategoryController::class, 'store'])->name('store');
            Route::put('/{id}',              [CategoryController::class, 'update'])->name('update');
            Route::delete('/{id}',           [CategoryController::class, 'destroy'])->name('destroy');
            Route::post('/reorder',          [CategoryController::class, 'reorder'])->name('reorder');
        });

        // ── التقييمات ──
        Route::prefix('reviews')->name('reviews.')->group(function () {
            Route::get('/',                  [ReviewController::class, 'index'])->name('index');
            Route::patch('/{id}/hide',       [ReviewController::class, 'hide'])->name('hide');
            Route::patch('/{id}/show',       [ReviewController::class, 'restore'])->name('restore');
        });

        // ── التقارير ──
        Route::get('/reports',               [ReportController::class, 'index'])->name('reports.index');

    });
