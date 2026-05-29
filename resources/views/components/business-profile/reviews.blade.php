{{--
|--------------------------------------------------------------------------
| Reviews — components/business-profile/reviews.blade.php
|--------------------------------------------------------------------------
| الوصف  : قسم التقييمات — ملخص + قائمة + نموذج كتابة تقييم
| Props  :
|   $business — Model<Business>  rating_avg, reviews_count
|   $reviews  — Collection<Review>  مع علاقات: user, reply
--}}

@props(['business', 'reviews' => collect()])

@php
    // حساب توزيع النجوم (1-5)
    $distribution = [];
    for ($i = 5; $i >= 1; $i--) {
        $count = $reviews->where('rating', $i)->count();
        $pct   = $business->reviews_count > 0
            ? round(($count / $business->reviews_count) * 100)
            : 0;
        $distribution[$i] = ['count' => $count, 'pct' => $pct];
    }
@endphp

<div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 space-y-6">

    {{-- ─── رأس القسم ─── --}}
    <div class="flex items-center justify-between">
        <h3 class="text-base font-bold text-gray-900">
            التقييمات والمراجعات
            @if($business->reviews_count > 0)
                <span class="text-sm font-normal text-gray-400">({{ $business->reviews_count }})</span>
            @endif
        </h3>
        @auth
            <button
                x-data
                @click="$dispatch('open-review-form')"
                class="px-4 py-2 bg-accent-600 hover:bg-accent-700 text-white text-sm font-semibold rounded-xl transition-colors"
            >
                + اكتب تقييمك
            </button>
        @else
            <a href="{{ route('login') }}"
               class="px-4 py-2 border border-primary-200 text-primary-600 hover:bg-primary-50 text-sm font-semibold rounded-xl transition-colors">
                سجّل دخولك للتقييم
            </a>
        @endauth
    </div>

    {{-- ─── ملخص التقييمات ─── --}}
    @if($business->reviews_count > 0)
        <div class="flex flex-col sm:flex-row gap-6 pb-6 border-b border-gray-100">

            {{-- الرقم الكبير --}}
            <div class="text-center shrink-0">
                <div class="text-5xl font-extrabold text-gray-900">
                    {{ number_format($business->rating_avg, 1) }}
                </div>
                <div class="flex justify-center gap-0.5 my-2" aria-hidden="true">
                    @for($i = 1; $i <= 5; $i++)
                        <svg class="w-5 h-5 {{ $i <= round($business->rating_avg) ? 'text-amber-400' : 'text-gray-200' }}"
                             fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                        </svg>
                    @endfor
                </div>
                <div class="text-xs text-gray-400">{{ $business->reviews_count }} تقييم</div>
            </div>

            {{-- شريط التوزيع --}}
            <div class="flex-1 space-y-1.5">
                @foreach($distribution as $star => $data)
                    <div class="flex items-center gap-2">
                        <span class="text-xs text-gray-500 w-6 text-left shrink-0">{{ $star }}★</span>
                        <div class="flex-1 bg-gray-100 rounded-full h-2 overflow-hidden">
                            <div
                                class="h-full bg-amber-400 rounded-full transition-all duration-500"
                                style="width: {{ $data['pct'] }}%"
                                role="progressbar"
                                aria-valuenow="{{ $data['pct'] }}"
                                aria-valuemin="0"
                                aria-valuemax="100"
                            ></div>
                        </div>
                        <span class="text-xs text-gray-400 w-8 text-left shrink-0">{{ $data['count'] }}</span>
                    </div>
                @endforeach
            </div>

        </div>
    @endif

    {{-- ─── نموذج كتابة تقييم ─── --}}
    @auth
        <div
            x-data="reviewForm()"
            x-show="open"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 -translate-y-2"
            x-transition:enter-end="opacity-100 translate-y-0"
            @open-review-form.window="open = true"
            class="bg-primary-50 border border-primary-100 rounded-2xl p-5 space-y-4"
            x-cloak
        >
            <h4 class="text-sm font-bold text-gray-800">شاركنا رأيك في {{ $business->name_ar }}</h4>

            <form action="{{ route('businesses.reviews.store', $business->slug) }}" method="POST" @submit="submitting = true">
                @csrf

                {{-- اختيار النجوم --}}
                <div class="flex items-center gap-1 mb-4" role="group" aria-label="اختر تقييمك">
                    @for($i = 1; $i <= 5; $i++)
                        <button
                            type="button"
                            @click="rating = {{ $i }}"
                            @mouseenter="hover = {{ $i }}"
                            @mouseleave="hover = 0"
                            :aria-pressed="rating >= {{ $i }}"
                            aria-label="{{ $i }} نجوم"
                        >
                            <svg
                                class="w-8 h-8 transition-colors cursor-pointer"
                                :class="(hover || rating) >= {{ $i }} ? 'text-amber-400' : 'text-gray-200'"
                                fill="currentColor" viewBox="0 0 20 20"
                            >
                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                            </svg>
                        </button>
                    @endfor
                    <input type="hidden" name="rating" :value="rating">
                    <span class="text-sm text-gray-500 mr-2" x-text="ratingLabels[rating] || 'اختر تقييمك'"></span>
                </div>

                {{-- نص التقييم --}}
                <textarea
                    name="comment"
                    rows="3"
                    maxlength="500"
                    placeholder="اكتب تجربتك مع هذا المتجر... (اختياري)"
                    class="w-full border border-gray-200 focus:border-primary-400 rounded-xl px-4 py-3 text-sm text-gray-800 placeholder-gray-400 outline-none resize-none transition-colors"
                ></textarea>

                {{-- أزرار --}}
                <div class="flex gap-3 mt-3">
                    <button
                        type="submit"
                        :disabled="rating === 0 || submitting"
                        class="px-5 py-2.5 bg-accent-600 hover:bg-accent-700 disabled:opacity-50 disabled:cursor-not-allowed text-white text-sm font-semibold rounded-xl transition-colors"
                    >
                        <span x-show="!submitting">إرسال التقييم</span>
                        <span x-show="submitting" x-cloak>جاري الإرسال...</span>
                    </button>
                    <button
                        type="button"
                        @click="open = false"
                        class="px-5 py-2.5 bg-white border border-gray-200 text-gray-600 text-sm font-semibold rounded-xl transition-colors hover:bg-gray-50"
                    >
                        إلغاء
                    </button>
                </div>
            </form>
        </div>
    @endauth

    {{-- ─── قائمة التقييمات ─── --}}
    @if($reviews->isNotEmpty())
        <div class="space-y-5">
            @foreach($reviews as $review)
                <article class="border-b border-gray-100 last:border-0 pb-5 last:pb-0">

                    {{-- المستخدم + التقييم + التاريخ --}}
                    <div class="flex items-start justify-between gap-3 mb-3">
                        <div class="flex items-center gap-3">
                            {{-- Avatar --}}
                            <div class="w-9 h-9 rounded-full bg-primary-100 flex items-center justify-center shrink-0">
                                @if($review->user->avatar)
                                    <img src="{{ Storage::url($review->user->avatar) }}"
                                         alt="{{ $review->user->name }}"
                                         class="w-full h-full rounded-full object-cover">
                                @else
                                    <span class="text-sm font-bold text-primary-700">
                                        {{ mb_substr($review->user->name, 0, 1) }}
                                    </span>
                                @endif
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-gray-900">{{ $review->user->name }}</p>
                                <p class="text-xs text-gray-400">{{ $review->created_at->diffForHumans() }}</p>
                            </div>
                        </div>

                        {{-- النجوم --}}
                        <div class="flex items-center gap-0.5 shrink-0" :aria-label="'تقييم {{ $review->rating }} من 5'">
                            @for($i = 1; $i <= 5; $i++)
                                <svg class="w-3.5 h-3.5 {{ $i <= $review->rating ? 'text-amber-400' : 'text-gray-200' }}"
                                     fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                </svg>
                            @endfor
                        </div>
                    </div>

                    {{-- نص التقييم --}}
                    @if($review->comment)
                        <p class="text-sm text-gray-700 leading-relaxed mb-3">{{ $review->comment }}</p>
                    @endif

                    {{-- رد صاحب المتجر --}}
                    @if($review->reply)
                        <div class="bg-gray-50 border border-gray-100 rounded-xl p-4 mt-3 me-4">
                            <div class="flex items-center gap-2 mb-2">
                                <span class="text-xs font-bold text-primary-700">
                                    🏪 رد {{ $business->name_ar }}
                                </span>
                                <span class="text-xs text-gray-400">
                                    {{ $review->reply->created_at->diffForHumans() }}
                                </span>
                            </div>
                            <p class="text-sm text-gray-700">{{ $review->reply->reply }}</p>
                        </div>
                    @endif

                    {{-- زر الإبلاغ --}}
                    @auth
                        @if(auth()->id() !== $review->user_id)
                            <div class="mt-2">
                                <button
                                    class="text-xs text-gray-400 hover:text-red-500 transition-colors"
                                    aria-label="الإبلاغ عن هذا التقييم"
                                >
                                    إبلاغ
                                </button>
                            </div>
                        @endif
                    @endauth

                </article>
            @endforeach
        </div>

    @elseif($business->reviews_count === 0)
        {{-- حالة لا تقييمات --}}
        <div class="text-center py-8 text-gray-400">
            <span class="text-4xl block mb-2" aria-hidden="true">⭐</span>
            <p class="text-sm font-medium text-gray-600">لا توجد تقييمات بعد</p>
            <p class="text-xs mt-1">كن أول من يقيّم هذا المتجر</p>
        </div>
    @endif

</div>

@push('scripts')
<script>
function reviewForm() {
    return {
        open: false,
        rating: 0,
        hover: 0,
        submitting: false,
        ratingLabels: {
            1: 'سيء جداً',
            2: 'سيء',
            3: 'مقبول',
            4: 'جيد',
            5: 'ممتاز',
        },
    };
}
</script>
@endpush
