{{--
|--------------------------------------------------------------------------
| Featured Businesses — components/home/featured-businesses.blade.php
|--------------------------------------------------------------------------
| الوصف: قسم المتاجر المميزة في الصفحة الرئيسية
| Props:
|   $businesses — Collection<Business> (is_featured=true, status=approved)
--}}

@props(['businesses' => collect()])

<section class="py-14 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- رأس القسم --}}
        <div class="flex items-center justify-between mb-8">
            <div>
                <h2 class="text-2xl font-extrabold text-gray-900">
                    <span class="text-amber-500" aria-hidden="true">⭐</span>
                    المتاجر المميزة
                </h2>
                <p class="text-sm text-gray-500 mt-1">أبرز المنشآت الموثوقة في قلقيلية</p>
            </div>
            <a href="{{ route('businesses.index') }}"
               class="text-sm font-semibold text-primary-600 hover:text-primary-700 transition-colors flex items-center gap-1">
                عرض الكل
                <svg class="w-4 h-4 rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </a>
        </div>

        {{-- شبكة البطاقات --}}
        @if($businesses->isNotEmpty())
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5">
                @foreach($businesses as $business)
                    {{-- بطاقة المتجر المشتركة --}}
                    <x-shared.business-card :business="$business" />
                @endforeach
            </div>

        {{-- حالة فارغة --}}
        @else
            <div class="text-center py-12 text-gray-400">
                <span class="text-5xl block mb-3" aria-hidden="true">🏪</span>
                <p class="text-sm">لا توجد متاجر مميزة حالياً</p>
            </div>
        @endif

    </div>
</section>
