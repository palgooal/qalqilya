{{--
|--------------------------------------------------------------------------
| Filter Chips — components/businesses/filter-chips.blade.php
|--------------------------------------------------------------------------
| الوصف  : شرائط الفلاتر السريعة (التصنيفات كـ Chips أفقية)
| Props  :
|   $categories    — Collection<Category>
|   $activeFilters — array  الفلاتر المفعّلة حالياً
--}}

@props([
    'categories'    => collect(),
    'activeFilters' => [],
])

<div class="flex items-center gap-2 overflow-x-auto pb-1 scrollbar-none">

    {{-- زر فتح الفلاتر (Mobile) --}}
    <button
        @click="filterSheetOpen = true"
        class="lg:hidden flex items-center gap-2 px-4 py-2.5 bg-white border border-gray-200 rounded-xl text-sm font-semibold text-gray-700 hover:border-primary-300 transition-colors shrink-0 shadow-sm"
        aria-label="فتح الفلاتر"
    >
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2a1 1 0 01-.293.707L13 13.414V19a1 1 0 01-.553.894l-4 2A1 1 0 017 21v-7.586L3.293 6.707A1 1 0 013 6V4z"/>
        </svg>
        فلتر
        @php
            $activeCount = collect($activeFilters)->filter(fn($v, $k) => $k !== 'q' && $k !== 'sort' && !empty($v))->count();
        @endphp
        @if($activeCount > 0)
            <span class="w-5 h-5 bg-primary-600 text-white text-xs rounded-full flex items-center justify-center font-bold">
                {{ $activeCount }}
            </span>
        @endif
    </button>

    {{-- فاصل --}}
    <div class="w-px h-6 bg-gray-200 shrink-0 hidden lg:block" aria-hidden="true"></div>

    {{-- الكل --}}
    <a
        href="{{ route('businesses.index', array_merge($activeFilters, ['category' => '', 'page' => ''])) }}"
        class="px-4 py-2 rounded-xl text-sm font-semibold transition-colors shrink-0
               {{ empty($activeFilters['category']) ? 'bg-primary-600 text-white shadow-sm' : 'bg-white border border-gray-200 text-gray-600 hover:border-primary-300 hover:text-primary-600' }}"
    >
        الكل
    </a>

    {{-- Chips التصنيفات --}}
    @foreach($categories->take(8) as $category)
        <a
            href="{{ route('businesses.index', array_merge($activeFilters, ['category' => $category->slug, 'page' => ''])) }}"
            class="flex items-center gap-1.5 px-4 py-2 rounded-xl text-sm font-semibold transition-colors shrink-0
                   {{ ($activeFilters['category'] ?? '') === $category->slug
                       ? 'bg-primary-600 text-white shadow-sm'
                       : 'bg-white border border-gray-200 text-gray-600 hover:border-primary-300 hover:text-primary-600' }}"
        >
            <span aria-hidden="true">{{ $category->icon ?? '' }}</span>
            {{ $category->name_ar }}
        </a>
    @endforeach

    {{-- Chip: مفتوح الآن --}}
    <a
        href="{{ route('businesses.index', array_merge($activeFilters, ['open_now' => empty($activeFilters['open_now']) ? 1 : '', 'page' => ''])) }}"
        class="flex items-center gap-1.5 px-4 py-2 rounded-xl text-sm font-semibold transition-colors shrink-0
               {{ !empty($activeFilters['open_now'])
                   ? 'bg-green-600 text-white shadow-sm'
                   : 'bg-white border border-gray-200 text-gray-600 hover:border-green-300 hover:text-green-600' }}"
    >
        <span class="w-2 h-2 rounded-full {{ !empty($activeFilters['open_now']) ? 'bg-white' : 'bg-green-500' }} inline-block" aria-hidden="true"></span>
        مفتوح الآن
    </a>

</div>
