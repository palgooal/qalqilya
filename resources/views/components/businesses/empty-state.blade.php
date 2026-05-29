{{--
|--------------------------------------------------------------------------
| Empty State — components/businesses/empty-state.blade.php
|--------------------------------------------------------------------------
| الوصف  : حالة عدم وجود نتائج بحث
| Props  :
|   $query — string  كلمة البحث التي لم تجد نتائج
--}}

@props(['query' => ''])

<div class="text-center py-20">
    <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-5" aria-hidden="true">
        <svg class="w-10 h-10 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
        </svg>
    </div>

    <h3 class="text-lg font-bold text-gray-800 mb-2">
        @if($query)
            لم نجد نتائج لـ "{{ $query }}"
        @else
            لا توجد متاجر مطابقة للفلاتر
        @endif
    </h3>

    <p class="text-sm text-gray-500 mb-6 max-w-sm mx-auto">
        جرب تغيير الفلاتر أو استخدام كلمات بحث مختلفة
    </p>

    {{-- اقتراحات --}}
    <div class="flex flex-wrap items-center justify-center gap-3">
        <a href="{{ route('businesses.index') }}"
           class="px-5 py-2.5 bg-primary-600 hover:bg-primary-700 text-white text-sm font-semibold rounded-xl transition-colors">
            عرض جميع المتاجر
        </a>
        <a href="{{ route('home') }}#categories"
           class="px-5 py-2.5 border border-gray-200 text-gray-700 hover:bg-gray-50 text-sm font-semibold rounded-xl transition-colors">
            تصفح التصنيفات
        </a>
    </div>

    {{-- اقتراح إضافة متجر --}}
    <p class="text-xs text-gray-400 mt-8">
        لم تجد ما تبحث عنه؟
        <a href="{{ route('businesses.create') }}" class="text-primary-600 hover:underline font-medium">
            اقترح إضافة منشأة
        </a>
    </p>
</div>
