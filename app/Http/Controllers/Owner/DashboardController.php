<?php

/*
|--------------------------------------------------------------------------
| DashboardController — لوحة تحكم صاحب المتجر
|--------------------------------------------------------------------------
| يعرض:
|   - إحصائيات المشاهدات والنقرات (7 أيام / 30 يوم)
|   - آخر التقييمات
|   - حالة المتجر والباقة
|   - تنبيهات (اعتماد معلق، طلبات وظائف جديدة)
*/

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Business;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View|RedirectResponse
    {
        $user = Auth::user();

        // جلب المتجر المرتبط بالمستخدم
        $business = Business::where('owner_id', $user->id)
            ->with([
                'category',
                'reviews' => fn($q) => $q->visible()->with('user')->latest()->limit(5),
                'subscription',
            ])
            ->withCount([
                'reviews',
                'jobs as active_jobs_count' => fn($q) => $q->active(),
                'jobs as total_jobs_count',
            ])
            ->first();

        // لا يوجد متجر → توجيه لإنشاء واحد
        if (!$business) {
            return redirect()->route('businesses.create')
                ->with('warning', 'لا يوجد متجر مرتبط بحسابك. ابدأ بتسجيل منشأتك.');
        }

        // ── إحصائيات المشاهدات (7 أيام الأخيرة) ──
        $stats = $this->getStats($business);

        // ── طلبات التوظيف الجديدة ──
        $newApplications = \App\Models\JobApplication::whereHas(
                'job', fn($q) => $q->where('business_id', $business->id)
            )
            ->where('status', 'new')
            ->count();

        return view('owner.dashboard.index', compact(
            'business',
            'stats',
            'newApplications',
        ));
    }

    // ── حساب إحصائيات المشاهدات والنقرات ──
    private function getStats(Business $business): array
    {
        $viewsTable = \DB::table('page_views')
            ->where('viewable_type', Business::class)
            ->where('viewable_id', $business->id);

        return [
            // مشاهدات آخر 7 أيام
            'views_7d'      => (clone $viewsTable)
                ->where('action', 'view')
                ->where('viewed_at', '>=', now()->subDays(7))
                ->count(),

            // مشاهدات آخر 30 يوم
            'views_30d'     => (clone $viewsTable)
                ->where('action', 'view')
                ->where('viewed_at', '>=', now()->subDays(30))
                ->count(),

            // نقرات واتساب آخر 30 يوم
            'whatsapp_30d'  => (clone $viewsTable)
                ->where('action', 'whatsapp_click')
                ->where('viewed_at', '>=', now()->subDays(30))
                ->count(),

            // نقرات هاتف آخر 30 يوم
            'phone_30d'     => (clone $viewsTable)
                ->where('action', 'phone_click')
                ->where('viewed_at', '>=', now()->subDays(30))
                ->count(),

            // بيانات الرسم البياني (7 أيام)
            'chart'         => $this->getChartData($business),
        ];
    }

    // ── بيانات الـ Chart (مشاهدات آخر 7 أيام يوماً بيوم) ──
    private function getChartData(Business $business): array
    {
        $data = \DB::table('page_views')
            ->where('viewable_type', Business::class)
            ->where('viewable_id', $business->id)
            ->where('action', 'view')
            ->where('viewed_at', '>=', now()->subDays(6)->startOfDay())
            ->selectRaw('DATE(viewed_at) as date, COUNT(*) as count')
            ->groupBy('date')
            ->orderBy('date')
            ->pluck('count', 'date')
            ->toArray();

        // ملء الأيام الفارغة بـ 0
        $labels = [];
        $values = [];
        for ($i = 6; $i >= 0; $i--) {
            $date     = now()->subDays($i)->toDateString();
            $labels[] = now()->subDays($i)->format('d/m');
            $values[] = $data[$date] ?? 0;
        }

        return ['labels' => $labels, 'values' => $values];
    }
}
