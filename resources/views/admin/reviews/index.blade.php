{{--
|--------------------------------------------------------------------------
| إدارة التقييمات — admin/reviews/index.blade.php
|--------------------------------------------------------------------------
--}}

@extends('layouts.admin')

@section('title', 'التقييمات')
@section('page-title', 'إدارة التقييمات والبلاغات')

@php
    $pendingCount    = \App\Models\Business::where('status','pending')->count();
    $reportedReviews = \App\Models\Review::where('reports_count','>',0)->where('is_hidden',false)->count();
@endphp

@section('content')

    {{-- فلاتر --}}
    <div class="flex gap-3 mb-6">
        <a href="{{ route('admin.reviews.index') }}"
           class="px-4 py-2 rounded-xl text-sm font-semibold transition-colors {{ !request()->hasAny(['reported','hidden']) ? 'bg-primary-600 text-white' : 'bg-white border border-gray-200 text-gray-600 hover:border-primary-300' }}">
            الكل
        </a>
        <a href="{{ route('admin.reviews.index', ['reported' => 1]) }}"
           class="px-4 py-2 rounded-xl text-sm font-semibold transition-colors {{ request('reported') ? 'bg-primary-600 text-white' : 'bg-white border border-gray-200 text-gray-600 hover:border-primary-300' }}">
            مُبلَّغ عنها
            @if($reportedReviews > 0)
                <span class="mr-1 px-1.5 py-0.5 bg-red-500 text-white text-xs rounded-full">{{ $reportedReviews }}</span>
            @endif
        </a>
        <a href="{{ route('admin.reviews.index', ['hidden' => 1]) }}"
           class="px-4 py-2 rounded-xl text-sm font-semibold transition-colors {{ request('hidden') ? 'bg-primary-600 text-white' : 'bg-white border border-gray-200 text-gray-600 hover:border-primary-300' }}">
            مخفية
        </a>
    </div>

    <div class="space-y-3">
        @forelse($reviews as $review)
            <div class="bg-white rounded-2xl border {{ $review->reports_count > 0 && !$review->is_hidden ? 'border-red-200' : 'border-gray-100' }} shadow-sm p-5">
                <div class="flex items-start justify-between gap-4 flex-wrap">
                    <div class="flex-1 min-w-0">
                        {{-- المستخدم والمتجر --}}
                        <div class="flex items-center gap-2 flex-wrap mb-2">
                            <span class="text-sm font-bold text-gray-900">{{ $review->user?->name }}</span>
                            <span class="text-xs text-gray-400">على</span>
                            <a href="{{ route('businesses.show', $review->business?->slug) }}" target="_blank"
                               class="text-sm font-semibold text-primary-600 hover:underline">
                                {{ $review->business?->name_ar }}
                            </a>
                            <div class="flex gap-0.5" aria-label="تقييم {{ $review->rating }}">
                                @for($i=1;$i<=5;$i++)
                                    <svg class="w-3.5 h-3.5 {{ $i<=$review->rating ? 'text-amber-400' : 'text-gray-200'}}" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                @endfor
                            </div>
                            <span class="text-xs text-gray-400">{{ $review->created_at->diffForHumans() }}</span>
                            @if($review->reports_count > 0)
                                <span class="px-2 py-0.5 bg-red-100 text-red-700 text-xs font-bold rounded-full">
                                    🚩 {{ $review->reports_count }} بلاغ
                                </span>
                            @endif
                            @if($review->is_hidden)
                                <span class="px-2 py-0.5 bg-gray-100 text-gray-600 text-xs font-semibold rounded-full">مخفي</span>
                            @endif
                        </div>
                        @if($review->comment)
                            <p class="text-sm text-gray-700">{{ $review->comment }}</p>
                        @endif
                    </div>

                    {{-- أزرار --}}
                    <div class="flex items-center gap-2 shrink-0">
                        @if(!$review->is_hidden)
                            <form method="POST" action="{{ route('admin.reviews.hide', $review->id) }}">
                                @csrf @method('PATCH')
                                <button type="submit" class="px-3 py-1.5 text-xs font-semibold text-red-600 border border-red-200 hover:bg-red-50 rounded-lg transition-colors">
                                    إخفاء
                                </button>
                            </form>
                        @else
                            <form method="POST" action="{{ route('admin.reviews.restore', $review->id) }}">
                                @csrf @method('PATCH')
                                <button type="submit" class="px-3 py-1.5 text-xs font-semibold text-green-600 border border-green-200 hover:bg-green-50 rounded-lg transition-colors">
                                    إظهار
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-16 text-center text-gray-400">
                <span class="text-4xl block mb-3" aria-hidden="true">⭐</span>
                <p class="text-sm">لا توجد تقييمات مطابقة</p>
            </div>
        @endforelse
    </div>

    <div class="mt-6">{{ $reviews->links('components.shared.pagination') }}</div>

@endsection
