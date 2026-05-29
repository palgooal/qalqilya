{{--
|--------------------------------------------------------------------------
| Main Info — components/business-profile/main-info.blade.php
|--------------------------------------------------------------------------
| الوصف  : القسم الرئيسي للمعلومات — الاسم، التقييم، الوصف، الوسوم
| Props  :
|   $business — Model<Business>  مع علاقات: tags
--}}

@props(['business'])

<div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 space-y-5">

    {{-- ─── الاسم + الشارات + التقييم ─── --}}
    <div class="flex items-start justify-between gap-4 flex-wrap">

        <div class="space-y-2">
            <h2 class="text-2xl font-extrabold text-gray-900">
                {{ $business->name_ar }}
                @if($business->name_en)
                    <span class="text-base font-normal text-gray-400 ms-2">{{ $business->name_en }}</span>
                @endif
            </h2>

            {{-- شارات --}}
            <div class="flex items-center gap-2 flex-wrap">
                @if($business->is_verified)
                    <span class="inline-flex items-center gap-1 px-2.5 py-1 bg-blue-50 text-blue-700 text-xs font-semibold rounded-full border border-blue-100">
                        <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                            <path fill-rule="evenodd" d="M6.267 3.455a3.066 3.066 0 001.745-.723 3.066 3.066 0 013.976 0 3.066 3.066 0 001.745.723 3.066 3.066 0 012.812 2.812c.051.643.304 1.254.723 1.745a3.066 3.066 0 010 3.976 3.066 3.066 0 00-.723 1.745 3.066 3.066 0 01-2.812 2.812 3.066 3.066 0 00-1.745.723 3.066 3.066 0 01-3.976 0 3.066 3.066 0 00-1.745-.723 3.066 3.066 0 01-2.812-2.812 3.066 3.066 0 00-.723-1.745 3.066 3.066 0 010-3.976 3.066 3.066 0 00.723-1.745 3.066 3.066 0 012.812-2.812zm7.44 5.252a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                        </svg>
                        موثوق
                    </span>
                @endif
                @if($business->is_featured)
                    <span class="inline-flex items-center gap-1 px-2.5 py-1 bg-amber-50 text-amber-700 text-xs font-semibold rounded-full border border-amber-100">
                        ⭐ مميز
                    </span>
                @endif
                @if($business->plan && $business->plan !== 'free')
                    <span class="inline-flex items-center gap-1 px-2.5 py-1 bg-purple-50 text-purple-700 text-xs font-semibold rounded-full border border-purple-100">
                        {{ ucfirst($business->plan) }}
                    </span>
                @endif
            </div>
        </div>

        {{-- التقييم الكبير --}}
        @if($business->rating_avg > 0)
            <div class="text-center bg-amber-50 border border-amber-100 rounded-2xl px-5 py-3">
                <div class="text-3xl font-extrabold text-amber-500">
                    {{ number_format($business->rating_avg, 1) }}
                </div>
                {{-- نجوم مرئية --}}
                <div class="flex items-center justify-center gap-0.5 my-1" aria-hidden="true">
                    @for($i = 1; $i <= 5; $i++)
                        <svg class="w-4 h-4 {{ $i <= round($business->rating_avg) ? 'text-amber-400' : 'text-gray-200' }}"
                             fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                        </svg>
                    @endfor
                </div>
                <div class="text-xs text-gray-500">{{ $business->reviews_count }} تقييم</div>
            </div>
        @endif

    </div>

    {{-- ─── الموقع ─── --}}
    @if($business->area || $business->address)
        <div class="flex items-start gap-2 text-sm text-gray-600">
            <svg class="w-4 h-4 text-primary-500 mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0zM15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
            </svg>
            <span>
                {{ $business->address ?? '' }}
                @if($business->address && $business->area) — @endif
                {{ $business->area ?? '' }}،
                قلقيلية
            </span>
        </div>
    @endif

    {{-- ─── الوصف ─── --}}
    @if($business->description || $business->description_ai)
        @php
            $description = $business->description ?: $business->description_ai;
        @endphp
        <div
            x-data="{ expanded: false }"
            class="text-sm text-gray-700 leading-relaxed"
        >
            <div
                :class="expanded ? '' : 'line-clamp-4'"
                class="transition-all"
            >
                {!! nl2br(e($description)) !!}
            </div>
            @if(strlen($description) > 300)
                <button
                    @click="expanded = !expanded"
                    class="mt-2 text-primary-600 hover:text-primary-700 text-sm font-semibold transition-colors"
                    :aria-expanded="expanded"
                >
                    <span x-show="!expanded">عرض المزيد ↓</span>
                    <span x-show="expanded" x-cloak>عرض أقل ↑</span>
                </button>
            @endif
        </div>
    @endif

    {{-- ─── الوسوم (Tags) ─── --}}
    @if($business->tags && $business->tags->isNotEmpty())
        <div class="flex flex-wrap gap-2">
            @foreach($business->tags as $tag)
                <a
                    href="{{ route('businesses.index', ['q' => $tag->name_ar]) }}"
                    class="px-3 py-1 bg-gray-100 hover:bg-primary-50 hover:text-primary-700 text-gray-600 text-xs font-medium rounded-full transition-colors"
                >
                    # {{ $tag->name_ar }}
                </a>
            @endforeach
        </div>
    @endif

    {{-- ─── روابط التواصل الاجتماعي ─── --}}
    @if($business->facebook_url || $business->instagram_url || $business->website)
        <div class="flex items-center gap-3 pt-2 border-t border-gray-50">
            <span class="text-xs text-gray-400">تابعنا:</span>
            @if($business->website)
                <a href="{{ $business->website }}" target="_blank" rel="noopener noreferrer"
                   class="text-gray-400 hover:text-primary-600 transition-colors"
                   aria-label="الموقع الإلكتروني">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"/>
                    </svg>
                </a>
            @endif
            @if($business->facebook_url)
                <a href="{{ $business->facebook_url }}" target="_blank" rel="noopener noreferrer"
                   class="text-gray-400 hover:text-blue-600 transition-colors"
                   aria-label="فيسبوك">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                    </svg>
                </a>
            @endif
            @if($business->instagram_url)
                <a href="{{ $business->instagram_url }}" target="_blank" rel="noopener noreferrer"
                   class="text-gray-400 hover:text-pink-600 transition-colors"
                   aria-label="انستغرام">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/>
                    </svg>
                </a>
            @endif
        </div>
    @endif

</div>
