<?php

namespace App\Http\Controllers\Public;

/*
|--------------------------------------------------------------------------
| BusinessController — صفحات المتاجر العامة
|--------------------------------------------------------------------------
| index  → GET /stores           قائمة المتاجر مع بحث وفلاتر وترتيب
| show   → GET /stores/{slug}    صفحة متجر مفردة
| create → GET /stores/create    نموذج تسجيل متجر جديد
| store  → POST /stores          حفظ المتجر الجديد
*/

use App\Http\Controllers\Controller;
use App\Models\Business;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

// ملاحظة: يتم إلغاء التعليق عند إنشاء الـ Models
// use App\Models\Business;
// use App\Models\Category;

class BusinessController extends Controller
{
    /**
     * ─────────────────────────────────────────────
     * قائمة المتاجر مع بحث وفلاتر
     * GET /stores
     * ─────────────────────────────────────────────
     */
    public function index(Request $request): View
    {
        // استخراج الفلاتر من الـ URL مع قيم افتراضية آمنة
        $filters = [
            'q'        => $request->input('q', ''),
            'category' => $request->input('category', ''),
            'area'     => $request->input('area', ''),
            'rating'   => $request->input('rating', ''),
            'open_now' => $request->boolean('open_now') ? '1' : '',
            'sort'     => $request->input('sort', 'rating'),
        ];

        // ── التصنيفات للفلاتر (كاش ساعة) ──
        $categories = Cache::remember('aq:categories:filter', now()->addHour(), function () {
            // return Category::active()
            //     ->withCount(['businesses' => fn($q) => $q->approved()])
            //     ->orderBy('sort_order')
            //     ->get();
            return collect();
        });

        // ── المناطق المتاحة (كاش ساعة) ──
        $areas = Cache::remember('aq:businesses:areas', now()->addHour(), function () {
            // return Business::approved()
            //     ->whereNotNull('area')
            //     ->distinct()
            //     ->orderBy('area')
            //     ->pluck('area')
            //     ->toArray();
            return config('qalqilya.areas', []);
        });

        // ── بناء الاستعلام ──
        // $query = Business::approved()
        //     ->with(['category'])
        //     ->withAvg('reviews', 'rating')
        //     ->withCount('reviews');

        // تطبيق فلتر البحث النصي
        // if (!empty($filters['q'])) {
        //     $query->where(function ($q) use ($filters) {
        //         $q->where('name_ar',     'like', "%{$filters['q']}%")
        //           ->orWhere('name_en',     'like', "%{$filters['q']}%")
        //           ->orWhere('description', 'like', "%{$filters['q']}%")
        //           ->orWhere('area',        'like', "%{$filters['q']}%");
        //     });
        // }

        // تطبيق فلتر التصنيف
        // if (!empty($filters['category'])) {
        //     $query->whereHas('category', fn($q) => $q->where('slug', $filters['category']));
        // }

        // تطبيق فلتر المنطقة
        // if (!empty($filters['area'])) {
        //     $query->where('area', $filters['area']);
        // }

        // تطبيق فلتر التقييم
        // if (!empty($filters['rating'])) {
        //     $query->where('rating_avg', '>=', (float) $filters['rating']);
        // }

        // تطبيق فلتر "مفتوح الآن"
        // if (!empty($filters['open_now'])) {
        //     $query->openNow(); // Scope في الـ Model
        // }

        // الترتيب
        // match ($filters['sort']) {
        //     'newest'  => $query->latest(),
        //     'reviews' => $query->orderByDesc('reviews_count'),
        //     'name'    => $query->orderBy('name_ar'),
        //     default   => $query->orderByDesc('is_featured')->orderByDesc('rating_avg'),
        // };

        // ── Pagination ──
        // $businesses = $query->paginate(15)->withQueryString();
        // $total      = $businesses->total();

        // مؤقت حتى تُنشأ الـ Models
        $businesses = new \Illuminate\Pagination\LengthAwarePaginator(
            collect(), 0, 15
        );
        $total = 0;

        return view('public.businesses.index', compact(
            'businesses',
            'categories',
            'areas',
            'filters',
            'total',
        ));
    }

    /**
     * ─────────────────────────────────────────────
     * صفحة المتجر المفردة
     * GET /stores/{slug}
     * ─────────────────────────────────────────────
     */
    public function show(string $slug): View
    {
        // جلب المت��ر مع كل علاقاته دفعة واحدة (Eager Loading)
        // $business = Business::approved()
        //     ->where('slug', $slug)
        //     ->with([
        //         'category',
        //         'subCategory',
        //         'hours',
        //         'gallery'  => fn($q) => $q->orderBy('sort_order'),
        //         'reviews'  => fn($q) => $q->where('is_hidden', false)
        //                                   ->with(['user', 'reply'])
        //                                   ->latest()
        //                                   ->limit(20),
        //         'tags',
        //     ])
        //     ->withAvg('reviews', 'rating')
        //     ->withCount('reviews')
        //     ->firstOrFail();

        // تسجيل مشاهدة عبر Queue (لا يؤثر على وقت التحميل)
        // dispatch(new \App\Jobs\RecordPageView(
        //     viewable: $business,
        //     ip: request()->ip(),
        //     userAgent: request()->userAgent(),
        //     userId: auth()->id(),
        //     action: 'view',
        // ));

        // المتاجر المشابهة (نفس التصنيف، بدون المتجر الحالي)
        // $related = Business::approved()
        //     ->where('category_id', $business->category_id)
        //     ->where('id', '!=', $business->id)
        //     ->with('category')
        //     ->withAvg('reviews', 'rating')
        //     ->withCount('reviews')
        //     ->orderByDesc('rating_avg')
        //     ->limit(4)
        //     ->get();

        // مؤقت حتى تُنشأ الـ Models
        abort(404);
    }

    /**
     * ─────────────────────────────────────────────
     * نموذج تسجيل متجر جديد
     * GET /stores/create
     * ─────────────────────────────────────────────
     */
    public function create(): View
    {
        $categories = Cache::remember('aq:categories:create', now()->addHour(), function () {
            return Category::active()->with('subCategories')->get();
        });

        $areas = config('qalqilya.areas', []);

        return view('public.businesses.create', compact('categories', 'areas'));
    }

    /**
     * ─────────────────────────────────────────────
     * حفظ المتجر الجديد
     * POST /stores
     * ─────────────────────────────────────────────
     */
    public function store(Request $request): RedirectResponse
    {
        if (! $request->user()) {
            return redirect()->route('login')
                ->with('warning', 'سجّل الدخول أولا حتى تتمكن من إرسال بيانات منشأتك.');
        }

        $validated = $request->validate([
            'name_ar'       => ['required', 'string', 'max:150'],
            'name_en'       => ['nullable', 'string', 'max:150'],
            'category_id'   => ['required', 'exists:categories,id'],
            'description'   => ['nullable', 'string', 'max:2000'],
            'phone'         => ['nullable', 'string', 'max:20'],
            'whatsapp'      => ['nullable', 'string', 'max:20'],
            'email'         => ['nullable', 'email', 'max:150'],
            'website'       => ['nullable', 'url', 'max:255'],
            'address'       => ['nullable', 'string', 'max:255'],
            'area'          => ['nullable', 'string', 'max:100'],
            'logo'          => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'cover_image'   => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'facebook_url'  => ['nullable', 'url', 'max:255'],
            'instagram_url' => ['nullable', 'url', 'max:255'],
        ]);

        if ($request->hasFile('logo')) {
            $validated['logo'] = $request->file('logo')->store('businesses/logos', 'public');
        }

        if ($request->hasFile('cover_image')) {
            $validated['cover_image'] = $request->file('cover_image')->store('businesses/covers', 'public');
        }

        Business::create([
            ...$validated,
            'owner_id' => $request->user()->id,
            'status'   => 'pending',
            'city'     => config('qalqilya.platform.city', 'قلقيلية'),
        ]);

        Cache::forget('aq:categories:create');

        return redirect()->route('businesses.index')
            ->with('success', 'تم إرسال بيانات منشأتك بنجاح. ستظهر في الدليل بعد مراجعة الإدارة.');
    }
}
