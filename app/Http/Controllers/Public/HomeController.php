<?php

namespace App\Http\Controllers\Public;

/*
|--------------------------------------------------------------------------
| HomeController — الصفحة الرئيسية
|--------------------------------------------------------------------------
| المسار: GET /
| المهام:
|   - جلب أبرز التصنيفات مع عدد المتاجر
|   - جلب المتاجر المميزة (is_featured=true)
|   - جلب آخر الوظائف النشطة
|   - إحصائيات الموقع (للـ Hero)
| الكاش: Redis — يتجدد كل 30 دقيقة لتخفيف الضغط على قاعدة البيانات
*/

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

// ملاحظة: يتم إلغاء التعليق عند إنشاء الـ Models
// use App\Models\Business;
// use App\Models\Category;
// use App\Models\Job;

class HomeController extends Controller
{
    /**
     * عرض الصفحة الرئيسية
     */
    public function index(): View
    {
        // ──────────────────────────────────────
        // التصنيفات — مخزنة كاش ساعة كاملة (لا تتغير كثيراً)
        // ──────────────────────────────────────
        $categories = Cache::remember('aq:home:categories', now()->addHour(), function () {
            // return Category::active()
            //     ->withCount(['businesses' => fn($q) => $q->approved()])
            //     ->orderBy('sort_order')
            //     ->limit(10)
            //     ->get();
            return collect(); // مؤقت حتى تُنشأ الـ Models
        });

        // ──────────────────────────────────────
        // المتاجر المميزة — تتجدد كل 30 دقيقة
        // ──────────────────────────────────────
        $featuredBusinesses = Cache::remember('aq:home:featured', now()->addMinutes(30), function () {
            // return Business::approved()
            //     ->featured()
            //     ->with(['category'])
            //     ->withAvg('reviews', 'rating')
            //     ->withCount('reviews')
            //     ->limit(8)
            //     ->get();
            return collect(); // مؤقت
        });

        // ──────────────────────────────────────
        // آخر الوظائف — تتجدد كل 15 دقيقة
        // ──────────────────────────────────────
        $latestJobs = Cache::remember('aq:home:jobs', now()->addMinutes(15), function () {
            // return Job::active()
            //     ->notExpired()
            //     ->with(['business'])
            //     ->latest()
            //     ->limit(5)
            //     ->get();
            return collect(); // مؤقت
        });

        // ──────────────────────────────────────
        // إحصائيات الموقع — تتجدد كل ساعة
        // ──────────────────────────────────────
        $stats = Cache::remember('aq:home:stats', now()->addHour(), function () {
            return [
                // 'businesses' => Business::approved()->count(),
                // 'jobs'       => Job::active()->notExpired()->count(),
                'businesses' => 0, // مؤقت
                'jobs'       => 0, // مؤقت
            ];
        });

        return view('public.home', compact(
            'categories',
            'featuredBusinesses',
            'latestJobs',
            'stats',
        ));
    }
}
