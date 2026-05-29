{{--
|--------------------------------------------------------------------------
| Map — components/business-profile/map.blade.php
|--------------------------------------------------------------------------
| الوصف  : خريطة Google Maps مضمنة مع زر اتجاهات
| Props  :
|   $business — Model<Business>  مع: latitude, longitude, name_ar, address
|
| ملاحظة : Google Maps Embed API مجاني للعرض البسيط
|           المفتاح يُقرأ من GOOGLE_MAPS_API_KEY في .env
--}}

@props(['business'])

<div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">

    {{-- رأس القسم --}}
    <div class="flex items-center justify-between px-5 py-4 border-b border-gray-100">
        <h3 class="text-base font-bold text-gray-900 flex items-center gap-2">
            <svg class="w-5 h-5 text-primary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0zM15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
            </svg>
            الموقع على الخريطة
        </h3>
        <a
            href="https://www.google.com/maps/dir/?api=1&destination={{ $business->latitude }},{{ $business->longitude }}"
            target="_blank"
            rel="noopener noreferrer"
            class="flex items-center gap-1.5 text-xs text-primary-600 hover:text-primary-700 font-semibold transition-colors"
        >
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/>
            </svg>
            احصل على الاتجاهات
        </a>
    </div>

    {{-- الخريطة المضمنة --}}
    @if(config('services.google_maps.key'))
        <iframe
            src="https://www.google.com/maps/embed/v1/place?key={{ config('services.google_maps.key') }}&q={{ $business->latitude }},{{ $business->longitude }}&zoom=16&language=ar"
            width="100%"
            height="280"
            style="border:0;"
            allowfullscreen=""
            loading="lazy"
            referrerpolicy="no-referrer-when-downgrade"
            title="موقع {{ $business->name_ar }} على الخريطة"
        ></iframe>
    @else
        {{-- Fallback: Static Map Thumbnail كرابط --}}
        <a
            href="https://www.google.com/maps?q={{ $business->latitude }},{{ $business->longitude }}"
            target="_blank"
            rel="noopener noreferrer"
            class="block relative bg-gray-100 hover:bg-gray-200 transition-colors"
            style="height: 280px;"
            aria-label="عرض {{ $business->name_ar }} على خرائط Google"
        >
            <div class="absolute inset-0 flex flex-col items-center justify-center gap-3 text-gray-500">
                <svg class="w-12 h-12 text-primary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                        d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0zM15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
                <div class="text-center">
                    <p class="text-sm font-semibold text-gray-700">{{ $business->address ?? 'قلقيلية، فلسطين' }}</p>
                    <p class="text-xs text-primary-600 mt-1">اضغط لعرض على خرائط Google</p>
                </div>
            </div>
        </a>
    @endif

</div>
