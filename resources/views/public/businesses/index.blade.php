{{--
|--------------------------------------------------------------------------
| صفحة قائمة المتاجر — public/businesses/index.blade.php
|--------------------------------------------------------------------------
| المتحكم : BusinessController@index
| المتغيرات المتوقعة:
|   $businesses  — LengthAwarePaginator<Business>
|   $categories  — Collection<Category>  (للفلاتر)
|   $areas       — array<string>         (المناطق المتاحة)
|   $filters     — array                 (الفلاتر المفعّلة حالياً من الـ URL)
|                  ['q', 'category', 'area', 'rating', 'open_now', 'sort']
|   $total       — int                   (إجمالي النتائج)
--}}

@extends('layouts.app')

@section('title', 'المتاجر في قلقيلية — اسأل قلقيلية')
@section('description', 'تصفح جميع المتاجر والمنشآت في مدينة قلقيلية — ابحث وفلتر حسب التصنيف والمنطقة والتقييم.')

@section('content')

<div
    {{-- Alpine.js: حالة الصفحة كاملة --}}
    x-data="businessFilters()"
    x-init="init()"
    class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8"
>

    {{-- ───────────────────────────────────────────
         Breadcrumb
    ─────────────────────────────────────────── --}}
    <x-shared.breadcrumb :items="[
        ['label' => 'الرئيسية', 'route' => 'home'],
        ['label' => 'المتاجر'],
    ]"/>

    {{-- ───────────────────────────────────────────
         رأس الصفحة: عنوان + شريط البحث
    ─────────────────────────────────────────── --}}
    <div class="mb-6">
        <h1 class="text-2xl font-extrabold text-gray-900 mb-4">
            المتاجر والمنشآت في قلقيلية
        </h1>
        <x-businesses.search-bar :value="$filters['q'] ?? ''" />
    </div>

    {{-- ───────────────────────────────────────────
         شريط الفلاتر السريعة (Chips) + أدوات العرض
    ─────────────────────────────────────────── --}}
    <x-businesses.filter-chips
        :categories="$categories ?? collect()"
        :active-filters="$filters ?? []"
    />

    <div class="flex flex-col lg:flex-row gap-6 mt-6">

        {{-- ───────────────────────────────────────
             Sidebar الفلاتر (Desktop)
             على الموبايل: Bottom Sheet (Alpine)
        ─────────────────────────────────────────── --}}
        <aside class="hidden lg:block lg:w-64 shrink-0">
            <x-businesses.filter-sidebar
                :categories="$categories ?? collect()"
                :areas="$areas ?? []"
                :filters="$filters ?? []"
            />
        </aside>

        {{-- ───────────────────────────────────────
             منطقة النتائج
        ─────────────────────────────────────────── --}}
        <div class="flex-1 min-w-0">

            {{-- شريط الترتيب + عدد النتائج + تبديل العرض --}}
            <x-businesses.results-header
                :total="$total ?? 0"
                :filters="$filters ?? []"
            />

            {{-- شبكة/قائمة المتاجر --}}
            @if(($businesses ?? collect())->isNotEmpty())

                {{-- Grid View --}}
                <div
                    x-show="viewMode === 'grid'"
                    class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-5 mt-5"
                >
                    @foreach($businesses as $business)
                        <x-shared.business-card :business="$business" />
                    @endforeach
                </div>

                {{-- List View --}}
                <div
                    x-show="viewMode === 'list'"
                    x-cloak
                    class="space-y-4 mt-5"
                >
                    @foreach($businesses as $business)
                        <x-shared.business-list-item :business="$business" />
                    @endforeach
                </div>

                {{-- Pagination --}}
                <div class="mt-10">
                    {{ $businesses->withQueryString()->links('components.shared.pagination') }}
                </div>

            @else
                {{-- حالة فارغة --}}
                <x-businesses.empty-state :query="$filters['q'] ?? ''" />
            @endif

        </div>
    </div>

    {{-- Bottom Sheet الفلاتر (Mobile) --}}
    <x-businesses.filter-bottom-sheet
        :categories="$categories ?? collect()"
        :areas="$areas ?? []"
        :filters="$filters ?? []"
    />

</div>

@endsection

{{-- ───────────────────────────────────────────────────────────────
     Alpine.js: منطق الصفحة
     - viewMode: grid | list
     - filterSheetOpen: فتح/إغلاق Bottom Sheet على الموبايل
─────────────────────────────────────────────────────────────── --}}
@push('scripts')
<script>
function businessFilters() {
    return {
        // وضع العرض — محفوظ في localStorage
        viewMode: localStorage.getItem('aq_view_mode') || 'grid',

        // حالة Bottom Sheet للموبايل
        filterSheetOpen: false,

        init() {
            // مزامنة وضع العرض مع localStorage
            this.$watch('viewMode', val => localStorage.setItem('aq_view_mode', val));
        },

        // تغيير وضع العرض
        setView(mode) {
            this.viewMode = mode;
        },

        // تقديم نموذج الفلاتر (يُستدعى عند تغيير أي فلتر)
        submitFilters() {
            this.$refs.filtersForm.submit();
        },
    };
}
</script>
@endpush
