{{--
|--------------------------------------------------------------------------
| Pagination — components/shared/pagination.blade.php
|--------------------------------------------------------------------------
| الوصف  : Pagination مخصص بتصميم المشروع
|           يُستدعى عبر: $paginator->links('components.shared.pagination')
--}}

@if ($paginator->hasPages())
<nav aria-label="تصفح الصفحات" class="flex items-center justify-between gap-4 flex-wrap">

    {{-- معلومات النتائج --}}
    <p class="text-sm text-gray-500">
        عرض
        <span class="font-semibold text-gray-800">{{ $paginator->firstItem() }}</span>
        –
        <span class="font-semibold text-gray-800">{{ $paginator->lastItem() }}</span>
        من
        <span class="font-semibold text-gray-800">{{ $paginator->total() }}</span>
        نتيجة
    </p>

    {{-- أزرار التنقل --}}
    <div class="flex items-center gap-1">

        {{-- السابق --}}
        @if ($paginator->onFirstPage())
            <span class="px-3 py-2 rounded-xl text-sm text-gray-300 cursor-not-allowed" aria-disabled="true">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}"
               class="px-3 py-2 rounded-xl text-sm text-gray-600 hover:bg-gray-100 transition-colors"
               rel="prev" aria-label="الصفحة السابقة">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </a>
        @endif

        {{-- أرقام الصفحات --}}
        @foreach ($elements as $element)
            @if (is_string($element))
                <span class="px-3 py-2 text-sm text-gray-400">{{ $element }}</span>
            @endif

            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <span
                            class="px-3.5 py-2 rounded-xl text-sm font-bold bg-primary-600 text-white"
                            aria-current="page"
                            aria-label="الصفحة {{ $page }}"
                        >{{ $page }}</span>
                    @else
                        <a
                            href="{{ $url }}"
                            class="px-3.5 py-2 rounded-xl text-sm text-gray-600 hover:bg-gray-100 transition-colors"
                            aria-label="الصفحة {{ $page }}"
                        >{{ $page }}</a>
                    @endif
                @endforeach
            @endif
        @endforeach

        {{-- التالي --}}
        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}"
               class="px-3 py-2 rounded-xl text-sm text-gray-600 hover:bg-gray-100 transition-colors"
               rel="next" aria-label="الصفحة التالية">
                <svg class="w-4 h-4 rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </a>
        @else
            <span class="px-3 py-2 rounded-xl text-sm text-gray-300 cursor-not-allowed" aria-disabled="true">
                <svg class="w-4 h-4 rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </span>
        @endif

    </div>
</nav>
@endif
