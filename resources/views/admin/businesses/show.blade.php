{{--
|--------------------------------------------------------------------------
| تفاصيل متجر للمراجعة — admin/businesses/show.blade.php
|--------------------------------------------------------------------------
--}}

@extends('layouts.admin')

@section('title', 'مراجعة: ' . $business->name_ar)
@section('page-title', 'مراجعة المتجر')

@php $pendingCount = \App\Models\Business::where('status','pending')->count(); @endphp

@section('content')

    <div class="mb-4">
        <a href="{{ url()->previous() }}" class="flex items-center gap-2 text-sm text-gray-500 hover:text-primary-600 transition-colors w-fit">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
            </svg>
            العودة
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- ─── المحتوى الرئيسي ─── --}}
        <div class="lg:col-span-2 space-y-5">

            {{-- بطاقة المعلومات الأساسية --}}
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
                <div class="flex items-start gap-4">
                    <div class="w-20 h-20 rounded-2xl overflow-hidden bg-gray-100 border border-gray-200 shrink-0">
                        @if($business->cover_image)
                            <img src="{{ Storage::url($business->cover_image) }}" alt="" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-3xl">🏪</div>
                        @endif
                    </div>
                    <div class="flex-1 min-w-0">
                        <h2 class="text-xl font-extrabold text-gray-900">{{ $business->name_ar }}</h2>
                        @if($business->name_en)
                            <p class="text-sm text-gray-400">{{ $business->name_en }}</p>
                        @endif
                        <div class="flex flex-wrap gap-2 mt-2">
                            @if($business->category)
                                <span class="px-2.5 py-1 bg-gray-100 text-gray-600 text-xs rounded-full">
                                    {{ $business->category->icon }} {{ $business->category->name_ar }}
                                </span>
                            @endif
                            @if($business->area)
                                <span class="px-2.5 py-1 bg-blue-50 text-blue-600 text-xs rounded-full">📍 {{ $business->area }}</span>
                            @endif
                        </div>
                    </div>
                </div>

                @if($business->description)
                    <div class="mt-4 pt-4 border-t border-gray-100">
                        <p class="text-sm font-semibold text-gray-700 mb-2">الوصف:</p>
                        <p class="text-sm text-gray-600 leading-relaxed">{{ $business->description }}</p>
                    </div>
                @endif
            </div>

            {{-- معلومات الاتصال --}}
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
                <h3 class="text-sm font-bold text-gray-800 mb-4">معلومات الاتصال</h3>
                <div class="grid grid-cols-2 gap-3 text-sm">
                    @foreach([
                        ['label' => 'الهاتف',    'value' => $business->phone],
                        ['label' => 'واتساب',    'value' => $business->whatsapp],
                        ['label' => 'البريد',    'value' => $business->email],
                        ['label' => 'الموقع',    'value' => $business->website],
                        ['label' => 'العنوان',   'value' => $business->address],
                        ['label' => 'المدينة',   'value' => $business->city],
                    ] as $item)
                        @if($item['value'])
                            <div>
                                <p class="text-xs text-gray-400">{{ $item['label'] }}</p>
                                <p class="font-medium text-gray-700 truncate">{{ $item['value'] }}</p>
                            </div>
                        @endif
                    @endforeach
                </div>
            </div>

            {{-- معرض الصور --}}
            @if($business->gallery->isNotEmpty())
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
                    <h3 class="text-sm font-bold text-gray-800 mb-4">الصور المرفوعة ({{ $business->gallery->count() }})</h3>
                    <div class="grid grid-cols-3 sm:grid-cols-4 gap-3">
                        @foreach($business->gallery as $img)
                            <div class="aspect-square rounded-xl overflow-hidden bg-gray-100">
                                <img src="{{ Storage::url($img->image_path) }}" alt="" class="w-full h-full object-cover">
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            {{-- ساعات العمل --}}
            @if($business->hours->isNotEmpty())
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
                    <h3 class="text-sm font-bold text-gray-800 mb-4">ساعات العمل</h3>
                    @php $dayNames = ['الأحد','الاثنين','الثلاثاء','الأربعاء','الخميس','الجمعة','السبت']; @endphp
                    <div class="space-y-2">
                        @foreach($business->hours->sortBy('day_of_week') as $hour)
                            <div class="flex items-center justify-between text-sm py-1.5 border-b border-gray-50 last:border-0">
                                <span class="font-medium text-gray-700 w-24">{{ $dayNames[$hour->day_of_week] }}</span>
                                @if($hour->is_open)
                                    <span class="text-gray-600" dir="ltr">
                                        {{ \Carbon\Carbon::parse($hour->open_time)->format('h:i A') }}
                                        —
                                        {{ \Carbon\Carbon::parse($hour->close_time)->format('h:i A') }}
                                    </span>
                                @else
                                    <span class="text-red-400 text-xs">مغلق</span>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

        </div>

        {{-- ─── Sidebar: قرار الاعتماد ─── --}}
        <div class="space-y-4">

            {{-- حالة المتجر --}}
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
                <h3 class="text-sm font-bold text-gray-800 mb-4">قرار الاعتماد</h3>

                {{-- الحالة الحالية --}}
                @php
                    $statusClasses = ['approved' => 'bg-green-100 text-green-700', 'pending' => 'bg-amber-100 text-amber-700', 'rejected' => 'bg-red-100 text-red-700', 'suspended' => 'bg-gray-100 text-gray-600'];
                    $statusLabels  = ['approved' => 'معتمد', 'pending' => 'بانتظار المراجعة', 'rejected' => 'مرفوض', 'suspended' => 'موقوف'];
                @endphp
                <div class="mb-4 p-3 {{ $statusClasses[$business->status] ?? 'bg-gray-100 text-gray-600' }} rounded-xl text-sm font-semibold text-center">
                    {{ $statusLabels[$business->status] ?? $business->status }}
                </div>

                @if($business->status === 'rejected' && $business->rejection_reason)
                    <div class="mb-4 p-3 bg-red-50 border border-red-100 rounded-xl text-xs text-red-700">
                        <p class="font-semibold mb-1">سبب الرفض:</p>
                        <p>{{ $business->rejection_reason }}</p>
                    </div>
                @endif

                {{-- زر الاعتماد --}}
                @if($business->status !== 'approved')
                    <form method="POST" action="{{ route('admin.businesses.approve', $business->id) }}" class="mb-3">
                        @csrf @method('PATCH')
                        <button type="submit"
                                class="w-full py-3 bg-green-600 hover:bg-green-700 text-white font-bold text-sm rounded-xl transition-colors">
                            ✓ اعتماد المتجر
                        </button>
                    </form>
                @endif

                {{-- نموذج الرفض --}}
                @if($business->status !== 'rejected')
                    <div x-data="{ open: false }">
                        <button @click="open = !open"
                                class="w-full py-2.5 border-2 border-red-200 text-red-600 hover:bg-red-50 font-semibold text-sm rounded-xl transition-colors">
                            ✗ رفض مع سبب
                        </button>
                        <div x-show="open" x-cloak class="mt-3 space-y-2">
                            <form method="POST" action="{{ route('admin.businesses.reject', $business->id) }}">
                                @csrf @method('PATCH')
                                <textarea name="rejection_reason" rows="3" required minlength="10"
                                          placeholder="اكتب سبب الرفض للمالك..."
                                          class="w-full px-3 py-2 border border-red-200 rounded-xl text-sm resize-none focus:outline-none focus:border-red-400 transition-all"></textarea>
                                <button type="submit"
                                        class="w-full py-2.5 bg-red-600 hover:bg-red-700 text-white font-bold text-sm rounded-xl transition-colors mt-2">
                                    إرسال الرفض
                                </button>
                            </form>
                        </div>
                    </div>
                @endif

                {{-- تعليق/رفع تعليق --}}
                <form method="POST" action="{{ route('admin.businesses.suspend', $business->id) }}" class="mt-3">
                    @csrf @method('PATCH')
                    <button type="submit"
                            class="w-full py-2.5 border border-gray-200 text-gray-600 hover:bg-gray-50 font-semibold text-sm rounded-xl transition-colors">
                        {{ $business->status === 'suspended' ? '↩ رفع التعليق' : '⏸ تعليق المتجر' }}
                    </button>
                </form>

                {{-- تمييز --}}
                <form method="POST" action="{{ route('admin.businesses.feature', $business->id) }}" class="mt-2">
                    @csrf @method('PATCH')
                    <button type="submit"
                            class="w-full py-2.5 border border-amber-200 text-amber-600 hover:bg-amber-50 font-semibold text-sm rounded-xl transition-colors">
                        {{ $business->is_featured ? '★ إلغاء التمييز' : '⭐ تمييز المتجر' }}
                    </button>
                </form>
            </div>

            {{-- بيانات المالك --}}
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
                <h3 class="text-sm font-bold text-gray-800 mb-3">بيانات المالك</h3>
                <div class="space-y-2 text-sm">
                    <div class="flex items-center gap-2">
                        <div class="w-8 h-8 bg-primary-100 rounded-full flex items-center justify-center shrink-0">
                            <span class="text-xs font-bold text-primary-700">{{ mb_substr($business->owner?->name ?? 'م', 0, 1) }}</span>
                        </div>
                        <div>
                            <p class="font-semibold text-gray-800">{{ $business->owner?->name }}</p>
                            <p class="text-xs text-gray-400">{{ $business->owner?->email }}</p>
                        </div>
                    </div>
                    <p class="text-xs text-gray-400">انضم {{ $business->owner?->created_at->diffForHumans() }}</p>
                </div>
            </div>

        </div>
    </div>

@endsection
