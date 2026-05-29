{{--
|--------------------------------------------------------------------------
| Contact Sidebar — components/business-profile/contact-sidebar.blade.php
|--------------------------------------------------------------------------
| الوصف  : Sidebar اليمين — معلومات الاتصال + التقييم + مشاركة
|           Sticky على Desktop
| Props  :
|   $business — Model<Business>
--}}

@props(['business'])

<div class="space-y-4">

    {{-- ─── بطاقة الاتصال الرئيسية ─── --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 space-y-4">

        {{-- التقييم المختصر --}}
        @if($business->rating_avg > 0)
            <div class="flex items-center gap-3 pb-4 border-b border-gray-100">
                <div class="flex items-center gap-1" aria-label="التقييم {{ $business->rating_avg }} من 5">
                    @for($i = 1; $i <= 5; $i++)
                        <svg class="w-4 h-4 {{ $i <= round($business->rating_avg) ? 'text-amber-400' : 'text-gray-200' }}"
                             fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                        </svg>
                    @endfor
                </div>
                <span class="text-sm font-bold text-gray-800">{{ number_format($business->rating_avg, 1) }}</span>
                <span class="text-xs text-gray-400">({{ $business->reviews_count }} تقييم)</span>
            </div>
        @endif

        {{-- أزرار التواصل الرئيسية --}}
        <div class="space-y-2.5">

            {{-- واتساب --}}
            @if($business->whatsapp)
                <a
                    href="https://wa.me/{{ preg_replace('/\D/', '', $business->whatsapp) }}?text={{ urlencode('مرحباً، وجدتكم عبر اسأل قلقيلية') }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="flex items-center gap-3 w-full px-4 py-3 bg-[#25D366] hover:bg-[#1ebe5d] text-white font-semibold text-sm rounded-xl transition-colors"
                    aria-label="تواصل عبر واتساب"
                >
                    <svg class="w-5 h-5 shrink-0" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413z"/>
                    </svg>
                    تواصل عبر واتساب
                </a>
            @endif

            {{-- هاتف --}}
            @if($business->phone)
                <a
                    href="tel:{{ $business->phone }}"
                    class="flex items-center gap-3 w-full px-4 py-3 bg-primary-600 hover:bg-primary-700 text-white font-semibold text-sm rounded-xl transition-colors"
                    aria-label="اتصل الآن {{ $business->phone }}"
                >
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                    </svg>
                    {{ $business->phone }}
                </a>
            @endif

            {{-- موقع إلكتروني --}}
            @if($business->website)
                <a
                    href="{{ $business->website }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="flex items-center gap-3 w-full px-4 py-3 bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold text-sm rounded-xl transition-colors"
                    aria-label="زيارة الموقع الإلكتروني"
                >
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"/>
                    </svg>
                    زيارة الموقع
                </a>
            @endif

            {{-- اتجاهات Google --}}
            @if($business->latitude && $business->longitude)
                <a
                    href="https://www.google.com/maps/dir/?api=1&destination={{ $business->latitude }},{{ $business->longitude }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="flex items-center gap-3 w-full px-4 py-3 bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold text-sm rounded-xl transition-colors"
                    aria-label="الحصول على الاتجاهات"
                >
                    <svg class="w-5 h-5 shrink-0 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0zM15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    الاتجاهات على الخريطة
                </a>
            @endif

        </div>

    </div>

    {{-- ─── بطاقة المشاركة ─── --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
        <h4 class="text-sm font-bold text-gray-700 mb-3">شارك هذا المتجر</h4>
        <div class="flex items-center gap-2">

            {{-- نسخ الرابط --}}
            <button
                x-data="{ copied: false }"
                @click="
                    navigator.clipboard.writeText(window.location.href);
                    copied = true;
                    setTimeout(() => copied = false, 2000)
                "
                class="flex-1 flex items-center justify-center gap-2 py-2.5 border border-gray-200 hover:bg-gray-50 text-gray-600 text-xs font-semibold rounded-xl transition-colors"
                :aria-label="copied ? 'تم النسخ' : 'نسخ الرابط'"
            >
                <svg x-show="!copied" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                </svg>
                <svg x-show="copied" x-cloak class="w-4 h-4 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
                <span x-text="copied ? 'تم النسخ!' : 'نسخ الرابط'"></span>
            </button>

            {{-- مشاركة واتساب --}}
            <a
                href="https://wa.me/?text={{ urlencode($business->name_ar . ' — ' . url()->current()) }}"
                target="_blank"
                rel="noopener noreferrer"
                class="flex items-center justify-center gap-2 py-2.5 px-3 bg-[#25D366]/10 hover:bg-[#25D366]/20 text-[#128C7E] text-xs font-semibold rounded-xl transition-colors"
                aria-label="مشاركة عبر واتساب"
            >
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413z"/>
                </svg>
                واتساب
            </a>

        </div>
    </div>

</div>
