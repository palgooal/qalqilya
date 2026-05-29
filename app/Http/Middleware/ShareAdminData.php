<?php

/*
|--------------------------------------------------------------------------
| ShareAdminData Middleware
|--------------------------------------------------------------------------
| يُشارك بيانات الـ Admin Layout تلقائياً في كل صفحات /admin
| حتى لا يحتاج كل Controller إلى تمريرها يدوياً
*/

namespace App\Http\Middleware;

use App\Models\Business;
use App\Models\Review;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\View;

class ShareAdminData
{
    public function handle(Request $request, Closure $next)
    {
        if ($request->is('admin*')) {
            // عدد المتاجر المعلقة (كاش 5 دقائق)
            $pendingCount = Cache::remember('aq:admin:pending_count', now()->addMinutes(5), function () {
                return Business::where('status', 'pending')->count();
            });

            // تقييمات مُبلَّغ عنها
            $reportedReviews = Cache::remember('aq:admin:reported_reviews', now()->addMinutes(5), function () {
                return Review::where('reports_count', '>', 0)->where('is_hidden', false)->count();
            });

            View::share('pendingCount',    $pendingCount);
            View::share('reportedReviews', $reportedReviews);
        }

        return $next($request);
    }
}
