{{--
|--------------------------------------------------------------------------
| قائمة المتاجر — admin/businesses/index.blade.php
|--------------------------------------------------------------------------
--}}

@extends('layouts.admin')

@section('title', 'المتاجر')
@section('page-title', 'إدارة المتاجر')

@php $pendingCount = $counts['pending']; @endphp

@section('content')

    {{-- فلاتر وبحث --}}
    <form method="GET" action="{{ route('admin.businesses.index') }}"
          class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4 mb-6 flex flex-wrap gap-3 items-end">

        <div class="flex-1 min-w-48">
            <input type="search" name="q" value="{{ request('q') }}"
                   placeholder="ابحث باسم المتجر..."
                   class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-primary-500 transition-all">
        </div>

        <div>
            <select name="status" class="px-4 py-2.5 border border-gray-200 rounded-xl text-sm bg-white focus:outline-none focus:border-primary-500 transition-all">
                <option value="">كل الحالات</option>
                @foreach(['approved' => 'معتمد', 'pending' => 'معلق', 'rejected' => 'مرفوض', 'suspended' => 'موقوف'] as $val => $lbl)
                    <option value="{{ $val }}" {{ request('status') === $val ? 'selected' : '' }}>{{ $lbl }}</option>
                @endforeach
            </select>
        </div>

        <button type="submit" class="px-5 py-2.5 bg-primary-600 hover:bg-primary-700 text-white text-sm font-semibold rounded-xl transition-colors">
            بحث
        </button>
        @if(request()->hasAny(['q', 'status', 'category']))
            <a href="{{ route('admin.businesses.index') }}"
               class="px-4 py-2.5 border border-gray-200 text-gray-600 text-sm font-semibold rounded-xl hover:bg-gray-50 transition-colors">
                مسح
            </a>
        @endif
    </form>

    {{-- إحصائيات سريعة --}}
    <div class="flex gap-3 mb-4 overflow-x-auto pb-1">
        @foreach([
            ['label' => 'الكل',     'value' => $counts['all'],      'status' => ''],
            ['label' => 'معتمدة',   'value' => $counts['approved'],  'status' => 'approved'],
            ['label' => 'معلقة',    'value' => $counts['pending'],   'status' => 'pending'],
            ['label' => 'مرفوضة',   'value' => $counts['rejected'],  'status' => 'rejected'],
        ] as $tab)
            <a href="{{ route('admin.businesses.index', array_merge(request()->except('status', 'page'), ['status' => $tab['status']])) }}"
               class="flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-semibold whitespace-nowrap transition-colors
                      {{ request('status', '') === $tab['status']
                          ? 'bg-primary-600 text-white shadow-sm'
                          : 'bg-white border border-gray-200 text-gray-600 hover:border-primary-300' }}">
                {{ $tab['label'] }}
                <span class="text-xs {{ request('status', '') === $tab['status'] ? 'bg-white/20' : 'bg-gray-100' }} px-1.5 py-0.5 rounded-full">
                    {{ $tab['value'] }}
                </span>
            </a>
        @endforeach
    </div>

    {{-- الجدول --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th class="text-right px-5 py-3.5 text-xs font-bold text-gray-500 uppercase tracking-wider">المتجر</th>
                        <th class="text-right px-5 py-3.5 text-xs font-bold text-gray-500 uppercase tracking-wider">المالك</th>
                        <th class="text-right px-5 py-3.5 text-xs font-bold text-gray-500 uppercase tracking-wider">التصنيف</th>
                        <th class="text-right px-5 py-3.5 text-xs font-bold text-gray-500 uppercase tracking-wider">الحالة</th>
                        <th class="text-right px-5 py-3.5 text-xs font-bold text-gray-500 uppercase tracking-wider">الباقة</th>
                        <th class="text-right px-5 py-3.5 text-xs font-bold text-gray-500 uppercase tracking-wider">التقييم</th>
                        <th class="px-5 py-3.5"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($businesses as $business)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-3">
                                    @if($business->cover_image)
                                        <img src="{{ Storage::url($business->cover_image) }}" alt=""
                                             class="w-9 h-9 rounded-lg object-cover border border-gray-200">
                                    @else
                                        <div class="w-9 h-9 rounded-lg bg-gray-100 flex items-center justify-center text-base">🏪</div>
                                    @endif
                                    <div>
                                        <p class="font-semibold text-gray-900">{{ $business->name_ar }}</p>
                                        <p class="text-xs text-gray-400">{{ $business->area ?? '—' }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-5 py-4 text-gray-600 text-xs">{{ $business->owner?->name ?? '—' }}</td>
                            <td class="px-5 py-4">
                                @if($business->category)
                                    <span class="text-xs text-gray-600">{{ $business->category->icon }} {{ $business->category->name_ar }}</span>
                                @endif
                            </td>
                            <td class="px-5 py-4">
                                @php
                                    $statusClasses = [
                                        'approved'  => 'bg-green-100 text-green-700',
                                        'pending'   => 'bg-amber-100 text-amber-700',
                                        'rejected'  => 'bg-red-100 text-red-700',
                                        'suspended' => 'bg-gray-100 text-gray-600',
                                    ];
                                    $statusLabels = ['approved' => 'معتمد', 'pending' => 'معلق', 'rejected' => 'مرفوض', 'suspended' => 'موقوف'];
                                @endphp
                                <span class="px-2.5 py-1 text-xs font-semibold rounded-full {{ $statusClasses[$business->status] ?? '' }}">
                                    {{ $statusLabels[$business->status] ?? $business->status }}
                                </span>
                            </td>
                            <td class="px-5 py-4">
                                <span class="text-xs {{ $business->plan !== 'free' ? 'text-amber-600 font-semibold' : 'text-gray-400' }}">
                                    {{ $business->plan_label }}
                                </span>
                            </td>
                            <td class="px-5 py-4">
                                @if($business->rating_avg > 0)
                                    <span class="flex items-center gap-1 text-xs">
                                        <span class="text-amber-400">★</span>
                                        {{ number_format($business->rating_avg, 1) }}
                                        <span class="text-gray-400">({{ $business->reviews_count }})</span>
                                    </span>
                                @else
                                    <span class="text-xs text-gray-300">—</span>
                                @endif
                            </td>
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-1.5 justify-end">
                                    <a href="{{ route('admin.businesses.show', $business->id) }}"
                                       class="px-3 py-1.5 text-xs font-semibold text-primary-600 border border-primary-200 hover:bg-primary-50 rounded-lg transition-colors">
                                        عرض
                                    </a>
                                    @if($business->status === 'pending')
                                        <form method="POST" action="{{ route('admin.businesses.approve', $business->id) }}">
                                            @csrf @method('PATCH')
                                            <button type="submit" class="px-3 py-1.5 text-xs font-bold text-white bg-green-600 hover:bg-green-700 rounded-lg transition-colors">
                                                اعتماد
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-12 text-center text-gray-400 text-sm">
                                لا توجد متاجر مطابقة
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-6">{{ $businesses->links('components.shared.pagination') }}</div>

@endsection
