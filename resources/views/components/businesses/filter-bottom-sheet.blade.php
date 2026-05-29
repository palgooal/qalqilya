{{--
|--------------------------------------------------------------------------
| Filter Bottom Sheet — components/businesses/filter-bottom-sheet.blade.php
|--------------------------------------------------------------------------
| الوصف  : Bottom Sheet للفلاتر على شاشات الموبايل
|           يستخدم نفس نموذج filter-sidebar (id="filters-form")
| Props  : نفس filter-sidebar
--}}

@props([
    'categories' => collect(),
    'areas'      => [],
    'filters'    => [],
])

{{-- Overlay --}}
<div
    x-show="filterSheetOpen"
    x-transition:enter="transition ease-out duration-200"
    x-transition:enter-start="opacity-0"
    x-transition:enter-end="opacity-100"
    x-transition:leave="transition ease-in duration-150"
    x-transition:leave-start="opacity-100"
    x-transition:leave-end="opacity-0"
    @click="filterSheetOpen = false"
    class="fixed inset-0 bg-black/50 z-40 lg:hidden"
    x-cloak
    aria-hidden="true"
></div>

{{-- Sheet --}}
<div
    x-show="filterSheetOpen"
    x-transition:enter="transition ease-out duration-300"
    x-transition:enter-start="translate-y-full"
    x-transition:enter-end="translate-y-0"
    x-transition:leave="transition ease-in duration-200"
    x-transition:leave-start="translate-y-0"
    x-transition:leave-end="translate-y-full"
    class="fixed bottom-0 right-0 left-0 z-50 lg:hidden bg-white rounded-t-3xl shadow-2xl max-h-[85vh] flex flex-col"
    x-cloak
    role="dialog"
    aria-modal="true"
    aria-label="فلاتر البحث"
>
    {{-- Handle + رأس --}}
    <div class="flex items-center justify-between px-5 py-4 border-b border-gray-100 shrink-0">
        <div class="w-10 h-1 bg-gray-200 rounded-full mx-auto absolute top-3 right-1/2 translate-x-1/2" aria-hidden="true"></div>
        <h2 class="text-base font-bold text-gray-900 mt-2">تصفية النتائج</h2>
        <button
            @click="filterSheetOpen = false"
            class="p-2 rounded-lg text-gray-500 hover:bg-gray-100 transition-colors mt-2"
            aria-label="إغلاق"
        >
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>
    </div>

    {{-- محتوى قابل للتمرير --}}
    <div class="flex-1 overflow-y-auto px-5 py-4 space-y-6">

        {{-- التصنيفات --}}
        @if($categories->isNotEmpty())
            <div>
                <h3 class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-3">التصنيف</h3>
                <div class="flex flex-wrap gap-2">
                    <a href="{{ route('businesses.index', array_merge($filters, ['category' => '', 'page' => ''])) }}"
                       class="px-3 py-1.5 rounded-xl text-sm font-semibold border transition-colors
                              {{ empty($filters['category']) ? 'bg-primary-600 text-white border-primary-600' : 'bg-white border-gray-200 text-gray-600' }}">
                        الكل
                    </a>
                    @foreach($categories as $cat)
                        <a href="{{ route('businesses.index', array_merge($filters, ['category' => $cat->slug, 'page' => ''])) }}"
                           class="flex items-center gap-1 px-3 py-1.5 rounded-xl text-sm font-semibold border transition-colors
                                  {{ ($filters['category'] ?? '') === $cat->slug ? 'bg-primary-600 text-white border-primary-600' : 'bg-white border-gray-200 text-gray-600' }}">
                            {{ $cat->icon ?? '' }} {{ $cat->name_ar }}
                        </a>
                    @endforeach
                </div>
            </div>
        @endif

        {{-- المنطقة --}}
        @if(!empty($areas))
            <div>
                <h3 class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-3">المنطقة</h3>
                <div class="flex flex-wrap gap-2">
                    <a href="{{ route('businesses.index', array_merge($filters, ['area' => '', 'page' => ''])) }}"
                       class="px-3 py-1.5 rounded-xl text-sm font-semibold border transition-colors
                              {{ empty($filters['area']) ? 'bg-primary-600 text-white border-primary-600' : 'bg-white border-gray-200 text-gray-600' }}">
                        الكل
                    </a>
                    @foreach($areas as $area)
                        <a href="{{ route('businesses.index', array_merge($filters, ['area' => $area, 'page' => ''])) }}"
                           class="px-3 py-1.5 rounded-xl text-sm font-semibold border transition-colors
                                  {{ ($filters['area'] ?? '') === $area ? 'bg-primary-600 text-white border-primary-600' : 'bg-white border-gray-200 text-gray-600' }}">
                            {{ $area }}
                        </a>
                    @endforeach
                </div>
            </div>
        @endif

        {{-- التقييم --}}
        <div>
            <h3 class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-3">التقييم</h3>
            <div class="flex flex-wrap gap-2">
                @foreach(['' => 'الكل', '4' => '4+ نجوم', '3' => '3+ نجوم'] as $val => $lbl)
                    <a href="{{ route('businesses.index', array_merge($filters, ['rating' => $val, 'page' => ''])) }}"
                       class="px-3 py-1.5 rounded-xl text-sm font-semibold border transition-colors
                              {{ ($filters['rating'] ?? '') === $val ? 'bg-primary-600 text-white border-primary-600' : 'bg-white border-gray-200 text-gray-600' }}">
                        {{ $lbl }}
                    </a>
                @endforeach
            </div>
        </div>

    </div>

    {{-- أزرار الأسفل --}}
    <div class="px-5 py-4 border-t border-gray-100 flex gap-3 shrink-0">
        <a
            href="{{ route('businesses.index', ['q' => $filters['q'] ?? '']) }}"
            class="flex-1 py-3 text-center text-sm font-semibold text-gray-700 border-2 border-gray-200 rounded-xl hover:bg-gray-50 transition-colors"
        >
            مسح الفلاتر
        </a>
        <button
            @click="filterSheetOpen = false"
            class="flex-1 py-3 text-sm font-semibold text-white bg-primary-600 hover:bg-primary-700 rounded-xl transition-colors"
        >
            عرض النتائج
        </button>
    </div>

</div>
