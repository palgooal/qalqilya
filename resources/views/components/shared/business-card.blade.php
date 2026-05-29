{{--
|--------------------------------------------------------------------------
| Business Card — components/shared/business-card.blade.php
|--------------------------------------------------------------------------
| الوصف: بطاقة عرض المتجر — تُستخدم في الرئيسية وصفحة القائمة والبحث
| Props:
|   $business — Model<Business>
|               الحقول المتوقعة:
|                 name_ar, slug, cover_image, category.name_ar
|                 rating_avg, reviews_count, area, is_featured, is_verified
|                 phone, whatsapp, isOpenNow() (method)
--}}

@props(['business'])

<article
    class="group bg-white rounded-2xl border border-gray-100 shadow-sm hover:shadow-md hover:-translate-y-0.5 transition-all duration-200 overflow-hidden flex flex-col"
    aria-label="{{ $business->name_ar }}"
>
    {{-- صورة المتجر --}}
    <a href="{{ route('businesses.show', $business->slug) }}" class="block relative overflow-hidden" tabindex="-1" aria-hidden="true">
        <img
            src="{{ $business->cover_image ? Storage::url($business->cover_image) : asset('images/placeholder-business.jpg') }}"
            alt="صورة {{ $business->name_ar }}"
            class="w-full h-44 object-cover group-hover:scale-105 transition-transform duration-300"
            loading="lazy"
        >

        {{-- شارات علوية --}}
        <div class="absolute top-3 right-3 flex flex-col gap-1.5">
            @if($business->is_featured)
                <span class="inline-flex items-center gap-1 px-2 py-0.5 bg-amber-100 text-amber-700 text-xs font-semibold rounded-full shadow-sm">
                    ⭐ مميز
                </span>
            @endif
            @if($business->is_verified)
                <span class="inline-flex items-center gap-1 px-2 py-0.5 bg-blue-100 text-blue-700 text-xs font-semibold rounded-full shadow-sm">
                    ✓ موثوق
                </span>
            @endif
        </div>

        {{-- شارة مفتوح/مغلق --}}
        @if(method_exists($business, 'isOpenNow'))
            <div class="absolute top-3 left-3">
                @if($business->isOpenNow())
                    <span class="inline-flex items-center gap-1 px-2 py-0.5 bg-green-100 text-green-700 text-xs font-semibold rounded-full shadow-sm">
                        <span class="w-1.5 h-1.5 rounded-full bg-green-500 animate-pulse inline-block"></span>
                        مفتوح
                    </span>
                @else
                    <span class="inline-flex items-center gap-1 px-2 py-0.5 bg-gray-100 text-gray-600 text-xs font-semibold rounded-full shadow-sm">
                        مغلق
                    </span>
                @endif
            </div>
        @endif
    </a>

    {{-- محتوى البطاقة --}}
    <div class="flex flex-col flex-1 p-4 gap-3">

        {{-- الاسم والتقييم --}}
        <div class="flex items-start justify-between gap-2">
            <a href="{{ route('businesses.show', $business->slug) }}"
               class="text-base font-bold text-gray-900 hover:text-primary-600 transition-colors leading-snug line-clamp-2 flex-1">
                {{ $business->name_ar }}
            </a>
            @if($business->rating_avg > 0)
                <div class="flex items-center gap-1 shrink-0" title="{{ $business->rating_avg }} من 5">
                    <span class="text-yellow-400 text-sm" aria-hidden="true">★</span>
                    <span class="text-sm font-bold text-gray-800">{{ number_format($business->rating_avg, 1) }}</span>
                    <span class="text-xs text-gray-400">({{ $business->reviews_count }})</span>
                </div>
            @endif
        </div>

        {{-- التصنيف والمنطقة --}}
        <div class="flex items-center gap-3 text-xs text-gray-500">
            @if($business->category)
                <span class="flex items-center gap-1">
                    <span aria-hidden="true">{{ $business->category->icon ?? '🏷️' }}</span>
                    {{ $business->category->name_ar }}
                </span>
            @endif
            @if($business->area)
                <span class="flex items-center gap-1">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                    </svg>
                    {{ $business->area }}
                </span>
            @endif
        </div>

        {{-- أزرار التواصل --}}
        <div class="flex items-center gap-2 mt-auto pt-2 border-t border-gray-50">
            @if($business->whatsapp)
                <a href="https://wa.me/{{ preg_replace('/\D/', '', $business->whatsapp) }}"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="flex-1 flex items-center justify-center gap-1.5 py-2 bg-[#25D366] hover:bg-[#1ebe5d] text-white text-xs font-semibold rounded-xl transition-colors"
                   aria-label="تواصل عبر واتساب مع {{ $business->name_ar }}">
                    <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413z"/>
                    </svg>
                    واتساب
                </a>
            @endif

            @if($business->phone)
                <a href="tel:{{ $business->phone }}"
                   class="flex-1 flex items-center justify-center gap-1.5 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-semibold rounded-xl transition-colors"
                   aria-label="اتصل بـ {{ $business->name_ar }}">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                    </svg>
                    اتصال
                </a>
            @endif

            <a href="{{ route('businesses.show', $business->slug) }}"
               class="p-2 bg-gray-100 hover:bg-primary-50 hover:text-primary-600 text-gray-500 rounded-xl transition-colors"
               aria-label="عرض تفاصيل {{ $business->name_ar }}">
                <svg class="w-4 h-4 rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </a>
        </div>

    </div>
</article>
