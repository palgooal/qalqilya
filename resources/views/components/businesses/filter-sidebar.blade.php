{{--
|--------------------------------------------------------------------------
| Filter Sidebar — components/businesses/filter-sidebar.blade.php
|--------------------------------------------------------------------------
| الوصف  : لوحة الفلاتر الجانبية (Desktop)
|           كل تغيير في فلتر يُقدّم النموذج مباشرة (لا AJAX)
| Props  :
|   $categories    — Collection<Category>
|   $areas         — array<string>
|   $filters       — array  الفلاتر الحالية من الـ URL
--}}

@props([
    'categories'   => collect(),
    'areas'        => [],
    'filters'      => [],
])

{{-- نموذج الفلاتر — يشاركه Sidebar و Bottom Sheet --}}
<form
    action="{{ route('businesses.index') }}"
    method="GET"
    x-ref="filtersForm"
    id="filters-form"
>
    {{-- إبقاء قيمة البحث --}}
    @if(!empty($filters['q']))
        <input type="hidden" name="q" value="{{ $filters['q'] }}">
    @endif

    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">

        {{-- ─── رأس ─── --}}
        <div class="flex items-center justify-between px-5 py-4 border-b border-gray-100">
            <h2 class="text-sm font-bold text-gray-900">تصفية النتائج</h2>
            @if(collect($filters)->filter(fn($v, $k) => $k !== 'q' && !empty($v))->isNotEmpty())
                <a
                    href="{{ route('businesses.index', ['q' => $filters['q'] ?? '']) }}"
                    class="text-xs text-red-500 hover:text-red-700 font-medium transition-colors"
                >
                    مسح الكل
                </a>
            @endif
        </div>

        {{-- ─── التصنيف ─── --}}
        @if($categories->isNotEmpty())
            <div class="px-5 py-4 border-b border-gray-100">
                <h3 class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-3">التصنيف</h3>
                <div class="space-y-2 max-h-52 overflow-y-auto">

                    {{-- الكل --}}
                    <label class="flex items-center gap-2.5 cursor-pointer group">
                        <input
                            type="radio"
                            name="category"
                            value=""
                            {{ empty($filters['category']) ? 'checked' : '' }}
                            @change="submitFilters()"
                            class="w-4 h-4 text-primary-600 border-gray-300 focus:ring-primary-500"
                        >
                        <span class="text-sm text-gray-700 group-hover:text-primary-600 transition-colors">الكل</span>
                    </label>

                    @foreach($categories as $category)
                        <label class="flex items-center gap-2.5 cursor-pointer group">
                            <input
                                type="radio"
                                name="category"
                                value="{{ $category->slug }}"
                                {{ ($filters['category'] ?? '') === $category->slug ? 'checked' : '' }}
                                @change="submitFilters()"
                                class="w-4 h-4 text-primary-600 border-gray-300 focus:ring-primary-500"
                            >
                            <span class="text-sm text-gray-700 group-hover:text-primary-600 transition-colors flex-1">
                                {{ $category->icon ?? '' }} {{ $category->name_ar }}
                            </span>
                            @if(isset($category->businesses_count))
                                <span class="text-xs text-gray-400">{{ $category->businesses_count }}</span>
                            @endif
                        </label>
                    @endforeach

                </div>
            </div>
        @endif

        {{-- ─── المنطقة ─── --}}
        @if(!empty($areas))
            <div class="px-5 py-4 border-b border-gray-100">
                <h3 class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-3">المنطقة</h3>
                <select
                    name="area"
                    @change="submitFilters()"
                    class="w-full text-sm border border-gray-200 rounded-xl px-3 py-2 text-gray-700 bg-white focus:outline-none focus:border-primary-400 transition-colors"
                >
                    <option value="">كل المناطق</option>
                    @foreach($areas as $area)
                        <option
                            value="{{ $area }}"
                            {{ ($filters['area'] ?? '') === $area ? 'selected' : '' }}
                        >{{ $area }}</option>
                    @endforeach
                </select>
            </div>
        @endif

        {{-- ─── التقييم ─── --}}
        <div class="px-5 py-4 border-b border-gray-100">
            <h3 class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-3">الحد الأدنى للتقييم</h3>
            <div class="space-y-2">
                @foreach([['value' => '', 'label' => 'الكل'], ['value' => '4', 'label' => '4 نجوم فأكثر'], ['value' => '3', 'label' => '3 نجوم فأكثر']] as $option)
                    <label class="flex items-center gap-2.5 cursor-pointer group">
                        <input
                            type="radio"
                            name="rating"
                            value="{{ $option['value'] }}"
                            {{ ($filters['rating'] ?? '') === $option['value'] ? 'checked' : '' }}
                            @change="submitFilters()"
                            class="w-4 h-4 text-primary-600 border-gray-300 focus:ring-primary-500"
                        >
                        <span class="text-sm text-gray-700 group-hover:text-primary-600 transition-colors">
                            @if($option['value'])
                                <span class="text-yellow-400" aria-hidden="true">★</span>
                            @endif
                            {{ $option['label'] }}
                        </span>
                    </label>
                @endforeach
            </div>
        </div>

        {{-- ─── الحالة ─── --}}
        <div class="px-5 py-4">
            <h3 class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-3">الحالة</h3>
            <label class="flex items-center gap-2.5 cursor-pointer group">
                <input
                    type="checkbox"
                    name="open_now"
                    value="1"
                    {{ !empty($filters['open_now']) ? 'checked' : '' }}
                    @change="submitFilters()"
                    class="w-4 h-4 rounded text-primary-600 border-gray-300 focus:ring-primary-500"
                >
                <span class="text-sm text-gray-700 group-hover:text-primary-600 transition-colors flex items-center gap-1.5">
                    <span class="w-2 h-2 rounded-full bg-green-500 inline-block" aria-hidden="true"></span>
                    مفتوح الآن فقط
                </span>
            </label>
        </div>

    </div>
</form>
