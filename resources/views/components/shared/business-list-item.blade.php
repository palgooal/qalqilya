{{--
|--------------------------------------------------------------------------
| Business List Item — components/shared/business-list-item.blade.php
|--------------------------------------------------------------------------
| الوصف  : عرض المتجر في وضع القائمة (List View) — أفقي ومضغوط
| Props  :
|   $business — Model<Business> (نفس حقول business-card)
--}}

@props(['business'])

<article
    class="group bg-white rounded-2xl border border-gray-100 shadow-sm hover:shadow-md transition-all duration-200 p-4 flex items-center gap-4"
    aria-label="{{ $business->name_ar }}"
>
    {{-- الصورة المصغرة --}}
    <a href="{{ route('businesses.show', $business->slug) }}" class="shrink-0" tabindex="-1" aria-hidden="true">
        <div class="w-20 h-20 rounded-xl overflow-hidden bg-gray-100">
            <img
                src="{{ $business->cover_image ? Storage::url($business->cover_image) : asset('images/placeholder-business.jpg') }}"
                alt="صورة {{ $business->name_ar }}"
                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"
                loading="lazy"
            >
        </div>
    </a>

    {{-- المعلومات --}}
    <div class="flex-1 min-w-0 space-y-1.5">
        <div class="flex items-start gap-2 flex-wrap">
            <a href="{{ route('businesses.show', $business->slug) }}"
               class="text-base font-bold text-gray-900 hover:text-primary-600 transition-colors truncate flex-1">
                {{ $business->name_ar }}
            </a>
            {{-- شارات --}}
            <div class="flex items-center gap-1.5 shrink-0">
                @if($business->is_featured)
                    <span class="text-xs px-2 py-0.5 bg-amber-100 text-amber-700 rounded-full font-semibold">⭐ مميز</span>
                @endif
                @if(method_exists($business, 'isOpenNow'))
                    @if($business->isOpenNow())
                        <span class="flex items-center gap-1 text-xs text-green-700 font-semibold">
                            <span class="w-1.5 h-1.5 rounded-full bg-green-500 animate-pulse" aria-hidden="true"></span>
                            مفتوح
                        </span>
                    @else
                        <span class="text-xs text-gray-500">مغلق</span>
                    @endif
                @endif
            </div>
        </div>

        {{-- التصنيف + المنطقة + التقييم --}}
        <div class="flex items-center gap-4 text-xs text-gray-500 flex-wrap">
            @if($business->category)
                <span>{{ $business->category->icon ?? '' }} {{ $business->category->name_ar }}</span>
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
            @if($business->rating_avg > 0)
                <span class="flex items-center gap-1">
                    <span class="text-yellow-400" aria-hidden="true">★</span>
                    <strong class="text-gray-800">{{ number_format($business->rating_avg, 1) }}</strong>
                    <span>({{ $business->reviews_count }})</span>
                </span>
            @endif
        </div>
    </div>

    {{-- أزرار التواصل --}}
    <div class="flex items-center gap-2 shrink-0">
        @if($business->whatsapp)
            <a href="https://wa.me/{{ preg_replace('/\D/', '', $business->whatsapp) }}"
               target="_blank" rel="noopener noreferrer"
               class="p-2.5 bg-[#25D366] hover:bg-[#1ebe5d] text-white rounded-xl transition-colors"
               aria-label="واتساب {{ $business->name_ar }}">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413z"/>
                </svg>
            </a>
        @endif
        <a href="{{ route('businesses.show', $business->slug) }}"
           class="px-4 py-2 text-xs font-semibold text-primary-600 border border-primary-200 hover:bg-primary-50 rounded-xl transition-colors"
           aria-label="عرض {{ $business->name_ar }}">
            التفاصيل
        </a>
    </div>
</article>
