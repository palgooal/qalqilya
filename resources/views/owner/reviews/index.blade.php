{{--
|--------------------------------------------------------------------------
| إدارة التقييمات — owner/reviews/index.blade.php
|--------------------------------------------------------------------------
--}}

@extends('layouts.owner', ['business' => $business])

@section('title', 'التقييمات')
@section('page-title', 'التقييمات والمراجعات')

@section('content')

@if($reviews->isEmpty())
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-16 text-center text-gray-400">
        <span class="text-5xl block mb-3" aria-hidden="true">⭐</span>
        <p class="text-sm">لا توجد تقييمات بعد</p>
    </div>
@else
    <div class="space-y-4">
        @foreach($reviews as $review)
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
                {{-- رأس التقييم --}}
                <div class="flex items-start justify-between gap-3 mb-3">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-full bg-primary-100 flex items-center justify-center shrink-0">
                            <span class="text-sm font-bold text-primary-700">{{ mb_substr($review->user->name, 0, 1) }}</span>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-gray-900">{{ $review->user->name }}</p>
                            <p class="text-xs text-gray-400">{{ $review->created_at->diffForHumans() }}</p>
                        </div>
                    </div>
                    <div class="flex gap-0.5">
                        @for($i = 1; $i <= 5; $i++)
                            <svg class="w-4 h-4 {{ $i <= $review->rating ? 'text-amber-400' : 'text-gray-200' }}" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                            </svg>
                        @endfor
                    </div>
                </div>

                @if($review->comment)
                    <p class="text-sm text-gray-700 mb-4">{{ $review->comment }}</p>
                @endif

                {{-- رد موجود --}}
                @if($review->reply)
                    <div class="bg-gray-50 border border-gray-100 rounded-xl p-4 mb-3">
                        <p class="text-xs font-bold text-primary-700 mb-1">ردك:</p>
                        <p class="text-sm text-gray-700">{{ $review->reply->reply }}</p>
                        <form method="POST" action="{{ route('owner.reviews.reply.delete', $review->id) }}" class="mt-2">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-xs text-red-500 hover:underline">حذف الرد</button>
                        </form>
                    </div>
                @else
                    {{-- نموذج الرد --}}
                    <div x-data="{ open: false }">
                        <button @click="open = !open"
                                class="text-sm text-primary-600 font-semibold hover:text-primary-700 transition-colors">
                            + رد على هذا التقييم
                        </button>
                        <form x-show="open" x-cloak method="POST"
                              action="{{ route('owner.reviews.reply', $review->id) }}"
                              class="mt-3 space-y-3" @submit="$el.querySelector('button[type=submit]').disabled = true">
                            @csrf
                            <textarea name="reply" rows="3" required minlength="5" maxlength="500"
                                      placeholder="اكتب ردك هنا..."
                                      class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm resize-none focus:outline-none focus:border-primary-500 transition-all"></textarea>
                            <div class="flex gap-3">
                                <button type="submit"
                                        class="px-5 py-2 bg-primary-600 hover:bg-primary-700 text-white text-sm font-semibold rounded-xl transition-colors">
                                    إرسال الرد
                                </button>
                                <button type="button" @click="open = false"
                                        class="px-5 py-2 border border-gray-200 text-gray-600 text-sm font-semibold rounded-xl hover:bg-gray-50 transition-colors">
                                    إلغاء
                                </button>
                            </div>
                        </form>
                    </div>
                @endif
            </div>
        @endforeach

        <div class="mt-6">{{ $reviews->links('components.shared.pagination') }}</div>
    </div>
@endif

@endsection
