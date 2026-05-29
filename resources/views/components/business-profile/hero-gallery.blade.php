{{--
|--------------------------------------------------------------------------
| Hero Gallery — components/business-profile/hero-gallery.blade.php
|--------------------------------------------------------------------------
| الوصف  : معرض الصور الرئيسي مع Image Slider بـ Alpine.js
| Props  :
|   $business — Model<Business>  مع علاقة gallery
--}}

@props(['business'])

@php
    // جمع كل الصور: الغلاف + معرض الصور
    $images = collect();
    if ($business->cover_image) {
        $images->push(['path' => $business->cover_image, 'caption' => $business->name_ar]);
    }
    if ($business->gallery) {
        $images = $images->merge(
            $business->gallery->map(fn($g) => ['path' => $g->image_path, 'caption' => $g->caption])
        );
    }
    // إذا لم تكن هناك صور، صورة placeholder
    if ($images->isEmpty()) {
        $images->push(['path' => null, 'caption' => $business->name_ar]);
    }
    $totalImages = $images->count();
@endphp

<section
    x-data="imageGallery({{ $totalImages }})"
    class="relative w-full bg-gray-900 rounded-2xl overflow-hidden"
    style="height: 400px;"
    aria-label="معرض صور {{ $business->name_ar }}"
>
    {{-- الصور --}}
    @foreach($images as $index => $image)
        <div
            x-show="current === {{ $index }}"
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            class="absolute inset-0"
        >
            @if($image['path'])
                <img
                    src="{{ Storage::url($image['path']) }}"
                    alt="{{ $image['caption'] ?? $business->name_ar }}"
                    class="w-full h-full object-cover"
                    @if($index > 0) loading="lazy" @endif
                >
            @else
                {{-- Placeholder --}}
                <div class="w-full h-full bg-gradient-to-br from-gray-700 to-gray-900 flex items-center justify-center">
                    <span class="text-6xl opacity-30" aria-hidden="true">🏪</span>
                </div>
            @endif
            {{-- تدرج سفلي للنص --}}
            <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent"></div>
        </div>
    @endforeach

    {{-- ─── شارات الحالة (أعلى يمين) ─── --}}
    <div class="absolute top-4 right-4 flex flex-col gap-2 z-10">
        @if($business->is_featured)
            <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-amber-400/90 backdrop-blur-sm text-amber-900 text-xs font-bold rounded-full shadow">
                ⭐ متجر مميز
            </span>
        @endif
        @if($business->is_verified)
            <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-blue-500/90 backdrop-blur-sm text-white text-xs font-bold rounded-full shadow">
                ✓ موثوق
            </span>
        @endif
    </div>

    {{-- ─── عداد الصور + زر عرض الكل (أعلى يسار) ─── --}}
    @if($totalImages > 1)
        <div class="absolute top-4 left-4 z-10">
            <span class="px-3 py-1.5 bg-black/50 backdrop-blur-sm text-white text-xs font-semibold rounded-full">
                <span x-text="current + 1">1</span> / {{ $totalImages }}
            </span>
        </div>
    @endif

    {{-- ─── أزرار التنقل (يمين/يسار) ─── --}}
    @if($totalImages > 1)
        <button
            @click="prev()"
            class="absolute right-3 top-1/2 -translate-y-1/2 z-10 w-10 h-10 bg-black/40 hover:bg-black/60 backdrop-blur-sm text-white rounded-full flex items-center justify-center transition-colors"
            aria-label="الصورة السابقة"
        >
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
            </svg>
        </button>
        <button
            @click="next()"
            class="absolute left-3 top-1/2 -translate-y-1/2 z-10 w-10 h-10 bg-black/40 hover:bg-black/60 backdrop-blur-sm text-white rounded-full flex items-center justify-center transition-colors"
            aria-label="الصورة التالية"
        >
            <svg class="w-5 h-5 rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
            </svg>
        </button>

        {{-- نقاط التنقل --}}
        <div class="absolute bottom-4 left-1/2 -translate-x-1/2 z-10 flex gap-1.5">
            @foreach($images as $index => $image)
                <button
                    @click="current = {{ $index }}"
                    :class="current === {{ $index }} ? 'bg-white w-6' : 'bg-white/50 w-2'"
                    class="h-2 rounded-full transition-all duration-300"
                    aria-label="الصورة {{ $index + 1 }}"
                ></button>
            @endforeach
        </div>
    @endif

    {{-- اسم المتجر (أسفل) --}}
    <div class="absolute bottom-0 right-0 left-0 p-5 z-10">
        <div class="flex items-end justify-between">
            <div>
                @if($business->category)
                    <span class="text-xs text-white/70 font-medium">
                        {{ $business->category->icon ?? '' }} {{ $business->category->name_ar }}
                    </span>
                @endif
                <h1 class="text-xl sm:text-2xl font-extrabold text-white mt-0.5 drop-shadow">
                    {{ $business->name_ar }}
                </h1>
            </div>
            {{-- زر مفضلة --}}
            @auth
                <button
                    x-data="{ saved: false }"
                    @click="saved = !saved"
                    class="w-10 h-10 bg-white/20 backdrop-blur-sm hover:bg-white/30 text-white rounded-full flex items-center justify-center transition-colors"
                    :aria-label="saved ? 'إزالة من المفضلة' : 'إضافة للمفضلة'"
                    :aria-pressed="saved"
                >
                    <svg class="w-5 h-5 transition-colors" :class="saved ? 'fill-red-400 stroke-red-400' : 'fill-transparent stroke-white'" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                    </svg>
                </button>
            @endauth
        </div>
    </div>

</section>

@push('scripts')
<script>
function imageGallery(total) {
    return {
        current: 0,
        total: total,
        // التالي مع التكرار
        next() { this.current = (this.current + 1) % this.total; },
        // السابق مع التكرار
        prev() { this.current = (this.current - 1 + this.total) % this.total; },
    };
}
</script>
@endpush
