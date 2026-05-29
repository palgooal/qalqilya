<?php

/*
|--------------------------------------------------------------------------
| Owner Routes — routes/owner.php
|--------------------------------------------------------------------------
| Prefix  : /dashboard
| Middleware: auth + role:business_owner|staff
| كل هذه المسارات تتطلب:
|   1. تسجيل الدخول (auth)
|   2. دور business_owner أو staff (CheckOwnerRole middleware)
*/

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Owner\DashboardController;
use App\Http\Controllers\Owner\ProfileController;
use App\Http\Controllers\Owner\GalleryController;
use App\Http\Controllers\Owner\JobController;
use App\Http\Controllers\Owner\ReviewController;

Route::prefix('dashboard')
    ->name('owner.')
    ->middleware(['auth', 'role:business_owner|staff|super_admin|city_admin'])
    ->group(function () {

        // ── الإحصائيات الرئيسية ──
        Route::get('/',                  [DashboardController::class, 'index'])->name('dashboard');

        // ── بيانات المتجر ──
        Route::get('/profile',           [ProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/profile',           [ProfileController::class, 'update'])->name('profile.update');
        Route::put('/profile/hours',     [ProfileController::class, 'updateHours'])->name('profile.hours');

        // ── معرض الصور ──
        Route::get('/gallery',           [GalleryController::class, 'index'])->name('gallery.index');
        Route::post('/gallery',          [GalleryController::class, 'store'])->name('gallery.store');
        Route::delete('/gallery/{id}',   [GalleryController::class, 'destroy'])->name('gallery.destroy');
        Route::post('/gallery/reorder',  [GalleryController::class, 'reorder'])->name('gallery.reorder');

        // ── الوظائف ──
        Route::get('/jobs',              [JobController::class, 'index'])->name('jobs.index');
        Route::get('/jobs/create',       [JobController::class, 'create'])->name('jobs.create');
        Route::post('/jobs',             [JobController::class, 'store'])->name('jobs.store');
        Route::get('/jobs/{id}/edit',    [JobController::class, 'edit'])->name('jobs.edit');
        Route::put('/jobs/{id}',         [JobController::class, 'update'])->name('jobs.update');
        Route::delete('/jobs/{id}',      [JobController::class, 'destroy'])->name('jobs.destroy');

        // ── طلبات التوظيف ──
        Route::get('/jobs/{id}/applications',           [JobController::class, 'applications'])->name('jobs.applications');
        Route::patch('/jobs/{jobId}/applications/{id}', [JobController::class, 'updateApplication'])->name('jobs.applications.update');

        // ── التقييمات ──
        Route::get('/reviews',           [ReviewController::class, 'index'])->name('reviews.index');
        Route::post('/reviews/{id}/reply', [ReviewController::class, 'reply'])->name('reviews.reply');
        Route::delete('/reviews/{id}/reply', [ReviewController::class, 'deleteReply'])->name('reviews.reply.delete');

    });
