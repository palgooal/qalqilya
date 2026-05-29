{{--
|--------------------------------------------------------------------------
| Mobile Sticky Bar — components/business-profile/mobile-sticky-bar.blade.php
|--------------------------------------------------------------------------
| الوصف  : شريط ثابت في أسفل الشاشة على الموبايل فقط
|           يظهر عند التمرير لأسفل ويختفي عند الأعلى
| Props  :
|   $business — Model<Business>
--}}

@props(['business'])

<div
    x-data="{ visible: false }"
    x-init="
        window.addEventListener('scroll', () => {
            visible = window.scrollY > 300;
        })
    "
    x-show="visible"
    x-transition:enter="transition ease-out duration-200"
    x-transition:enter-start="translate-y-full opacity-0"
    x-transition:enter-end="translate-y-0 opacity-100"
    x-transition:leave="transition ease-in duration-150"
    x-transition:leave-start="translate-y-0 opacity-100"
    x-transition:leave-end="translate-y-full opacity-0"
    class="fixed bottom-0 right-0 left-0 z-40 lg:hidden bg-white border-t border-gray-200 shadow-xl px-4 py-3"
    style="display: none;"
    aria-label="خيارات التواصل السريعة"
>
    <div class="flex items-center gap-3 max-w-lg mx-auto">

        {{-- واتساب --}}
        @if($business->whatsapp)
            <a
                href="https://wa.me/{{ preg_replace('/\D/', '', $business->whatsapp) }}"
                target="_blank"
                rel="noopener noreferrer"
                class="flex-1 flex items-center justify-center gap-2 py-3 bg-[#25D366] hover:bg-[#1ebe5d] text-white font-bold text-sm rounded-xl transition-colors"
                aria-label="واتساب"
            >
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413z"/>
                </svg>
                واتساب
            </a>
        @endif

        {{-- اتصال --}}
        @if($business->phone)
            <a
                href="tel:{{ $business->phone }}"
                class="flex-1 flex items-center justify-center gap-2 py-3 bg-primary-600 hover:bg-primary-700 text-white font-bold text-sm rounded-xl transition-colors"
                aria-label="اتصال"
            >
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                </svg>
                اتصال
            </a>
        @endif

        {{-- خريطة --}}
        @if($business->latitude && $business->longitude)
            <a
                href="https://www.google.com/maps/dir/?api=1&destination={{ $business->latitude }},{{ $business->longitude }}"
                target="_blank"
                rel="noopener noreferrer"
                class="w-12 h-12 flex items-center justify-center bg-gray-100 hover:bg-gray-200 text-gray-600 rounded-xl transition-colors shrink-0"
                aria-label="الاتجاهات"
            >
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0zM15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
            </a>
        @endif

    </div>
</div>
