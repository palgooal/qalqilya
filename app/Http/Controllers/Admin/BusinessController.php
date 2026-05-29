<?php

/*
|--------------------------------------------------------------------------
| Admin\BusinessController — إدارة واعتماد المتاجر
|--------------------------------------------------------------------------
*/

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Business;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class BusinessController extends Controller
{
    /** قائمة كل المتاجر مع بحث وفلاتر */
    public function index(Request $request): View
    {
        $businesses = Business::with(['owner', 'category'])
            ->when($request->q, fn($q, $term) =>
                $q->where('name_ar', 'like', "%{$term}%")
                  ->orWhere('name_en', 'like', "%{$term}%")
            )
            ->when($request->status, fn($q, $s) => $q->where('status', $s))
            ->when($request->category, fn($q, $c) => $q->where('category_id', $c))
            ->withCount('reviews')
            ->latest()
            ->paginate(20)
            ->withQueryString();

        $counts = [
            'all'      => Business::count(),
            'approved' => Business::where('status', 'approved')->count(),
            'pending'  => Business::where('status', 'pending')->count(),
            'rejected' => Business::where('status', 'rejected')->count(),
        ];

        return view('admin.businesses.index', compact('businesses', 'counts'));
    }

    /** المتاجر بانتظار الاعتماد */
    public function pending(): View
    {
        $businesses = Business::where('status', 'pending')
            ->with(['owner', 'category'])
            ->latest()
            ->paginate(20);

        return view('admin.businesses.pending', compact('businesses'));
    }

    /** تفاصيل متجر للمراجعة */
    public function show(int $id): View
    {
        $business = Business::with([
            'owner', 'category', 'subCategory',
            'hours', 'gallery', 'reviews.user',
        ])
        ->withCount('reviews')
        ->findOrFail($id);

        return view('admin.businesses.show', compact('business'));
    }

    /** اعتماد متجر */
    public function approve(int $id): RedirectResponse
    {
        $business = Business::findOrFail($id);
        $business->update([
            'status'      => 'approved',
            'approved_at' => now(),
            'approved_by' => Auth::id(),
            'rejection_reason' => null,
        ]);

        // إشعار المالك
        // $business->owner->notify(new BusinessApprovedNotification($business));

        // مسح كاش الإحصائيات
        \Cache::forget('aq:admin:stats');

        return back()->with('success', "تم اعتماد متجر \"{$business->name_ar}\" بنجاح.");
    }

    /** رفض متجر مع سبب */
    public function reject(Request $request, int $id): RedirectResponse
    {
        $request->validate([
            'rejection_reason' => ['required', 'string', 'min:10', 'max:500'],
        ], [
            'rejection_reason.required' => 'سبب الرفض مطلوب.',
            'rejection_reason.min'      => 'اكتب سبباً واضحاً (10 أحرف على الأقل).',
        ]);

        $business = Business::findOrFail($id);
        $business->update([
            'status'           => 'rejected',
            'rejection_reason' => $request->rejection_reason,
            'approved_by'      => Auth::id(),
        ]);

        // $business->owner->notify(new BusinessRejectedNotification($business));

        \Cache::forget('aq:admin:stats');

        return back()->with('success', "تم رفض متجر \"{$business->name_ar}\".");
    }

    /** تعليق متجر */
    public function suspend(int $id): RedirectResponse
    {
        $business = Business::findOrFail($id);
        $newStatus = $business->status === 'suspended' ? 'approved' : 'suspended';
        $business->update(['status' => $newStatus]);

        $msg = $newStatus === 'suspended' ? 'تم تعليق المتجر.' : 'تم رفع التعليق عن المتجر.';
        return back()->with('success', $msg);
    }

    /** تبديل حالة التمييز */
    public function toggleFeatured(int $id): RedirectResponse
    {
        $business = Business::findOrFail($id);
        $business->update(['is_featured' => !$business->is_featured]);

        $msg = $business->is_featured ? 'تم تمييز المتجر.' : 'تم إلغاء تمييز المتجر.';
        return back()->with('success', $msg);
    }

    /** حذف متجر (Soft Delete) */
    public function destroy(int $id): RedirectResponse
    {
        $business = Business::findOrFail($id);
        $name     = $business->name_ar;
        $business->delete();

        \Cache::forget('aq:admin:stats');
        return redirect()->route('admin.businesses.index')
            ->with('success', "تم حذف متجر \"{$name}\".");
    }
}
