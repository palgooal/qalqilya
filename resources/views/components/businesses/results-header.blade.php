{{--
|--------------------------------------------------------------------------
| Results Header — components/businesses/results-header.blade.php
|--------------------------------------------------------------------------
| الوصف  : شريط فوق النتائج — عدد النتائج + ترتيب + تبديل Grid/List
| Props  :
|   $total   — int   إجمالي النتائج
|   $filters — array الفلاتر الحالية
--}}

@props([
    'total'   => 0,
    'filters' => [],
])

<div class="flex items-center justify-between gap-4 flex-wrap">

    {{-- عدد النتائج --}}
    <p class="text-sm text-gray-500">
        @if($total > 0)
            <span class="font-bold text-gray-900">{{ number_format($total) }}</span> نتيجة
            @if(!empty($filters['q']))
                لـ "<span class="text-primary-600 font-semibold">{{ $filters['q'] }}</span>"
            @endif
        @else
            لا توجد نتائج
        @endif
    </p>

    <div class="flex items-center gap-3">

        {{-- قائمة الترتيب --}}
        <form action="{{ route('businesses.index') }}" method="GET" class="flex items-center gap-2">
            {{-- إبقاء الفلاتر الأخرى --}}
            @foreach(request()->except(['sort', 'page']) as $key => $val)
                <input type="hidden" name="{{ $key }}" value="{{ $val }}">
            @endforeach

            <label for="sort-select" class="text-xs text-gray-500 shrink-0">ترتيب حسب:</label>
            <select
                id="sort-select"
                name="sort"
                onchange="this.form.submit()"
                class="text-sm border border-gray-200 rounded-xl px-3 py-2 text-gray-700 bg-white focus:outline-none focus:border-primary-400 transition-colors"
            >
                @foreach([
                    'rating'  => 'الأعلى تقييماً',
                    'newest'  => 'الأحدث',
                    'reviews' => 'الأكثر مراجعات',
                    'name'    => 'الاسم أ-ي',
                ] as $value => $label)
                    <option value="{{ $value }}" {{ ($filters['sort'] ?? 'rating') === $value ? 'selected' : '' }}>
                        {{ $label }}
                    </option>
                @endforeach
            </select>
        </form>

        {{-- تبديل Grid / List --}}
        <div class="flex items-center bg-gray-100 rounded-xl p-1 gap-1" role="group" aria-label="طريقة العرض">
            <button
                @click="setView('grid')"
                :class="viewMode === 'grid' ? 'bg-white shadow-sm text-primary-600' : 'text-gray-500 hover:text-gray-700'"
                class="p-2 rounded-lg transition-all"
                aria-label="عرض شبكي"
                :aria-pressed="viewMode === 'grid'"
            >
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                    <path d="M5 3a2 2 0 00-2 2v2a2 2 0 002 2h2a2 2 0 002-2V5a2 2 0 00-2-2H5zM5 11a2 2 0 00-2 2v2a2 2 0 002 2h2a2 2 0 002-2v-2a2 2 0 00-2-2H5zM11 5a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V5zM11 13a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
                </svg>
            </button>
            <button
                @click="setView('list')"
                :class="viewMode === 'list' ? 'bg-white shadow-sm text-primary-600' : 'text-gray-500 hover:text-gray-700'"
                class="p-2 rounded-lg transition-all"
                aria-label="عرض قائمة"
                :aria-pressed="viewMode === 'list'"
            >
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                    <path fill-rule="evenodd" d="M3 4a1 1 0 000 2h14a1 1 0 100-2H3zm0 4a1 1 0 000 2h14a1 1 0 100-2H3zm0 4a1 1 0 000 2h14a1 1 0 100-2H3zm0 4a1 1 0 000 2h14a1 1 0 100-2H3z" clip-rule="evenodd"/>
                </svg>
            </button>
        </div>

    </div>
</div>
