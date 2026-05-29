<?php

/*
|--------------------------------------------------------------------------
| Admin\DashboardController
|--------------------------------------------------------------------------
| لوحة الإدارة الرئيسية — إحصائيات + تنبيهات + آخر النشاط
*/

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Business;
use App\Models\Review;
use App\Models\User;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        // ── الإحصائيات الرئيسية (كاش 10 دقائق) ──
        $stats = Cache::remember('aq:admin:stats', now()->addMinutes(10), function () {
            return [
                'total_businesses'    => Business::count(),
                'approved_businesses' => Business::where('status', 'approved')->count(),
                'pending_businesses'  => Business::where('status', 'pending')->count(),
                'total_users'         => User::count(),
                'total_reviews'       => Review::count(),
                'reported_reviews'    => Review::where('reports_count', '>', 0)
                                               ->where('is_hidden', false)->count(),
            ];
        });

        // ── المتاجر المعلقة (حديثة) ──
        $pendingBusinesses = Business::where('status', 'pending')
            ->with(['owner', 'category'])
            ->latest()
            ->limit(5)
            ->get();

        // ── آخر المستخدمين المسجلين ──
        $latestUsers = User::latest()->limit(5)->get();

        // ── آخر التقييمات المبلّغ عنها ──
        $reportedReviews = Review::where('reports_count', '>', 0)
            ->where('is_hidden', false)
            ->with(['user', 'business'])
            ->orderByDesc('reports_count')
            ->limit(5)
            ->get();

        // ── بيانات Chart (متاجر جديدة آخر 30 يوم) ──
        $chartData = $this->getRegistrationsChart();

        return view('admin.dashboard.index', compact(
            'stats',
            'pendingBusinesses',
            'latestUsers',
            'reportedReviews',
            'chartData',
        ));
    }

    private function getRegistrationsChart(): array
    {
        $data = \DB::table('businesses')
            ->where('created_at', '>=', now()->subDays(29)->startOfDay())
            ->selectRaw('DATE(created_at) as date, COUNT(*) as count')
            ->groupBy('date')
            ->orderBy('date')
            ->pluck('count', 'date')
            ->toArray();

        $labels = [];
        $values = [];
        for ($i = 29; $i >= 0; $i--) {
            $date     = now()->subDays($i)->toDateString();
            $labels[] = now()->subDays($i)->format('d/m');
            $values[] = $data[$date] ?? 0;
        }

        return ['labels' => $labels, 'values' => $values];
    }
}
