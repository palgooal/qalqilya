{{--
|--------------------------------------------------------------------------
| المتاجر المعلقة — admin/businesses/pending.blade.php
|--------------------------------------------------------------------------
--}}

@extends('layouts.admin')

@section('title', 'المتاجر بانتظار الاعتماد')
@section('page-title', 'المتاجر بانتظار الاعتماد')

@php $pendingCount = $businesses->total(); @endphp

@section('content')

@if($businesses->isEmpty())
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-16 text-center">
        <span class="text-5xl block mb-3" aria-hidden="true">✅</span>
        <p class="text-base font-semibold text-gray-700">رائع! لا توجد متاجر بانتظار الاعتماد</p>
        <p class="text-sm text-gray-400 mt-1">كل شيء محدّث</p>
    </div>
@else
    <div class="space-y-4">
        @foreach($businesses as $business)
            <div class="bg-white rounded-2xl border border-amber-100 shadow-sm overflow-hidden">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 p-5">

                    {{-- معلومات المتجر --}}
                    <div class="flex items-start gap-4 flex-1 min-w-0">
                        {{-- صورة الغلاف --}}
                        <div class="w-16 h-16 rounded-xl overflow-hidden bg-gray-100 border border-gray-200 shrink-0">
                            @if($business->cover_image)
                                <img src="{{ Storage::url($business->cover_image) }}" alt="" class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-2xl">🏪</div>
                            @endif
                        </div>

                        <div class="min-w-0 flex-1">
                            <div class="flex items-center gap-2 flex-wrap">
                                <h3 class="text-base font-bold text-gray-900">{{ $business->name_ar }}</h3>
                                @if($business->category)
                                    <span class="text-xs px-2 py-0.5 bg-gray-100 text-gray-600 rounded-full">
                                        {{ $business->category->icon }} {{ $business->category->name_ar }}
                                    </span>
                                @endif
                            </div>
                            <div class="flex flex-wrap gap-x-4 gap-y-1 mt-1.5 text-xs text-gray-500">
                                <span>👤 {{ $business->owner?->name }}</span>
                                @if($business->area)
                                    <span>📍 {{ $business->area }}</span>
                                @endif
                                @if($business->phone)
                                    <span>📞 {{ $business->phone }}</span>
                                @endif
                                <span>🕐 {{ $business->created_at->diffForHumans() }}</span>
                            </div>
                            @if($business->description)
                                <p class="text-xs text-gray-500 mt-2 line-clamp-2">{{ $business->description }}</p>
                            @endif
                        </div>
                    </div>

                    {{-- أزرار الإجراءات --}}
                    <div class="flex items-center gap-2 shrink-0">
                        <a href="{{ route('admin.businesses.show', $business->id) }}"
                           class="px-3 py-2 text-xs font-semibold text-gray-600 border border-gray-200 hover:bg-gray-50 rounded-xl transition-colors">
                            عرض التفاصيل
                        </a>

                        {{-- اعتماد سريع --}}
                        <form method="POST" action="{{ route('admin.businesses.approve', $business->id) }}">
                            @csrf @method('PATCH')
                            <button type="submit"
                                    class="px-3 py-2 text-xs font-bold text-white bg-green-600 hover:bg-green-700 rounded-xl transition-colors">
                                ✓ اعتماد
                            </button>
                        </form>

                        {{-- رفض --}}
                        <button
                            x-data
                            @click="$dispatch('open-reject-{{ $business->id }}')"
                            class="px-3 py-2 text-xs font-bold text-white bg-red-600 hover:bg-red-700 rounded-xl transition-colors">
                            ✗ رفض
                        </button>
                    </div>
                </div>

                {{-- نموذج الرفض (مخفي) --}}
                <div
                    x-data="{ open: false }"
                    @open-reject-{{ $business->id }}.window="open = true"
                    x-show="open" x-cloak
                    class="border-t border-red-100 bg-red-50 p-4"
                >
                    <form method="POST" action="{{ route('admin.businesses.reject', $business->id) }}"
                          class="flex items-start gap-3">
                        @csrf @method('PATCH')
                        <textarea
                            name="rejection_reason"
                            rows="2"
                            required
                            minlength="10"
                            placeholder="اكتب سبب الرفض للمالك..."
                            class="flex-1 px-3 py-2 border border-red-200 bg-white rounded-xl text-sm resize-none focus:outline-none focus:border-red-400 transition-all"
                        ></textarea>
                        <div class="flex flex-col gap-2 shrink-0">
                            <button type="submit"
                                    class="px-4 py-2 text-xs font-bold text-white bg-red-600 hover:bg-red-700 rounded-xl transition-colors">
                                إرسال الرفض
                            </button>
                            <button type="button" @click="open = false"
                                    class="px-4 py-2 text-xs font-semibold text-gray-600 border border-gray-200 rounded-xl hover:bg-white transition-colors">
                                إلغاء
                            </button>
                        </div>
                    </form>
                </div>

            </div>
        @endforeach

        <div class="mt-6">{{ $businesses->links('components.shared.pagination') }}</div>
    </div>
@endif

@endsection
