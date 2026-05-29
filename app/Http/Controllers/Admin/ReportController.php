<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Business;
use App\Models\User;
use App\Models\Review;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(): View
    {
        // ── إحصائيات المتاجر حسب التصنيف ──
        $byCategory = \DB::table('businesses')
            ->join('categories', 'businesses.category_id', '=', 'categories.id')
            ->where('businesses.status', 'approved')
            ->selectRaw('categories.name_ar, categories.icon, COUNT(*) as count')
            ->groupBy('categories.id', 'categories.name_ar', 'categories.icon')
            ->orderByDesc('count')
            ->get();

        // ── إحصائيات المتاجر حسب المنطقة ──
        $byArea = \DB::table('businesses')
            ->where('status', 'approved')
            ->whereNotNull('area')
            ->selectRaw('area, COUNT(*) as count')
            ->groupBy('area')
            ->orderByDesc('count')
            ->get();

        // ── نمو التسجيلات الشهري (12 شهر) ──
        $monthlyGrowth = \DB::table('businesses')
            ->where('created_at', '>=', now()->subYear())
            ->selectRaw('DATE_FORMAT(created_at, "%Y-%m") as month, COUNT(*) as count')
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        return view('admin.reports.index', compact('byCategory', 'byArea', 'monthlyGrowth'));
    }
}
