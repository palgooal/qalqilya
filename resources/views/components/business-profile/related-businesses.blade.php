{{--
|--------------------------------------------------------------------------
| Related Businesses — components/business-profile/related-businesses.blade.php
|--------------------------------------------------------------------------
| الوصف  : قسم المتاجر المشابهة (نفس التصنيف)
| Props  :
|   $businesses — Collection<Business>
--}}

@props(['businesses' => collect()])

<section class="mt-12" aria-label="متاجر مشابهة">
    <div class="flex items-center justify-between mb-6">
        <h3 class="text-xl font-extrabold text-gray-900">متاجر مشابهة قد تعجبك</h3>
        @if($businesses->first()?->category)
            <a href="{{ route('categories.show', $businesses->first()->category->slug) }}"
               class="text-sm font-semibold text-primary-600 hover:text-primary-700 transition-colors flex items-center gap-1">
                عرض الكل
                <svg class="w-4 h-4 rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </a>
        @endif
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        @foreach($businesses as $business)
            <x-shared.business-card :business="$business" />
        @endforeach
    </div>
</section>
