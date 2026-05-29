{{--
|--------------------------------------------------------------------------
| Owner Dashboard — owner/dashboard/index.blade.php
|--------------------------------------------------------------------------
| المتحكم : Owner\DashboardController@index
| المتغيرات:
|   $business        — Model<Business>
|   $stats           — array  ['views_7d', 'views_30d', 'whatsapp_30d', 'phone_30d', 'chart']
|   $newApplications — int    طلبات التوظيف الجديدة
--}}

@extends('layouts.owner', ['business' => $business])

@section('title', 'لوحة التحكم')
@section('page-title', 'لوحة التحكم')

@section('content')

    {{-- ─── تنبيهات الحالة ─── --}}
    @if($business->status === 'pending')
        <div class="mb-6 flex items-start gap-3 bg-amber-50 border border-amber-200 text-amber-800 px-4 py-4 rounded-2xl text-sm">
            <svg class="w-5 h-5 shrink-0 mt-0.5 text-amber-500" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
            </svg>
            <div>
                <p class="font-semibold">منشأتك قيد المراجعة</p>
                <p class="text-amber-700 mt-0.5">يراجع فريقنا بياناتك وسيتم إشعارك بالبريد الإلكتروني خلال 24 ساعة.</p>
            </div>
        </div>
    @elseif($business->status === 'rejected')
        <div class="mb-6 flex items-start gap-3 bg-red-50 border border-red-200 text-red-800 px-4 py-4 rounded-2xl text-sm">
            <svg class="w-5 h-5 shrink-0 mt-0.5 text-red-500" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
            </svg>
            <div>
                <p class="font-semibold">تم رفض طلب التسجيل</p>
                @if($business->rejection_reason)
                    <p class="text-red-700 mt-0.5">السبب: {{ $business->rejection_reason }}</p>
                @endif
                <a href="{{ route('owner.profile.edit') }}" class="mt-2 inline-block text-red-600 underline font-semibold">
                    تعديل البيانات وإعادة التقديم
                </a>
            </div>
        </div>
    @endif

    {{-- ─── بطاقات الإحصائيات ─── --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">

        <x-owner.stat-card
            label="مشاهدات (7 أيام)"
            :value="number_format($stats['views_7d'])"
            icon="eye"
            color="blue"
        />
        <x-owner.stat-card
            label="مشاهدات (30 يوم)"
            :value="number_format($stats['views_30d'])"
            icon="chart-bar"
            color="indigo"
        />
        <x-owner.stat-card
            label="نقرات واتساب"
            :value="number_format($stats['whatsapp_30d'])"
            icon="whatsapp"
            color="green"
        />
        <x-owner.stat-card
            label="نقرات الهاتف"
            :value="number_format($stats['phone_30d'])"
            icon="phone"
            color="orange"
        />

    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- ─── الرسم البياني ─── --}}
        <div class="lg:col-span-2 bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
            <h3 class="text-sm font-bold text-gray-800 mb-4">المشاهدات — آخر 7 أيام</h3>
            <div class="relative h-48">
                <canvas id="viewsChart" aria-label="مخطط المشاهدات"></canvas>
            </div>
        </div>

        {{-- ─── ملخص سريع ─── --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 space-y-4">
            <h3 class="text-sm font-bold text-gray-800">ملخص سريع</h3>

            <div class="space-y-3">
                {{-- التقييم --}}
                <div class="flex items-center justify-between">
                    <span class="text-sm text-gray-500">متوسط التقييم</span>
                    <div class="flex items-center gap-1">
                        <span class="text-amber-400 text-sm" aria-hidden="true">★</span>
                        <span class="text-sm font-bold text-gray-800">
                            {{ $business->rating_avg > 0 ? number_format($business->rating_avg, 1) : 'لا يوجد' }}
                        </span>
                        <span class="text-xs text-gray-400">({{ $business->reviews_count }})</span>
                    </div>
                </div>

                {{-- الوظائف --}}
                <div class="flex items-center justify-between">
                    <span class="text-sm text-gray-500">وظائف نشطة</span>
                    <div class="flex items-center gap-2">
                        <span class="text-sm font-bold text-gray-800">{{ $business->active_jobs_count }}</span>
                        @if($newApplications > 0)
                            <span class="px-2 py-0.5 bg-red-100 text-red-700 text-xs font-bold rounded-full">
                                {{ $newApplications }} جديد
                            </span>
                        @endif
                    </div>
                </div>

                {{-- الباقة --}}
                <div class="flex items-center justify-between">
                    <span class="text-sm text-gray-500">الباقة الحالية</span>
                    <span class="px-3 py-1 text-xs font-bold rounded-full
                        {{ $business->plan === 'gold' ? 'bg-amber-100 text-amber-700' :
                          ($business->plan === 'silver' ? 'bg-gray-100 text-gray-700' :
                          ($business->plan === 'enterprise' ? 'bg-purple-100 text-purple-700' :
                           'bg-gray-100 text-gray-500')) }}">
                        {{ $business->plan_label }}
                    </span>
                </div>

                {{-- حالة المتجر --}}
                <div class="flex items-center justify-between">
                    <span class="text-sm text-gray-500">حالة المتجر</span>
                    @if($business->status === 'approved')
                        <span class="flex items-center gap-1 text-xs text-green-700 font-semibold">
                            <span class="w-2 h-2 rounded-full bg-green-500" aria-hidden="true"></span>
                            معتمد
                        </span>
                    @elseif($business->status === 'pending')
                        <span class="flex items-center gap-1 text-xs text-amber-700 font-semibold">
                            <span class="w-2 h-2 rounded-full bg-amber-400" aria-hidden="true"></span>
                            قيد المراجعة
                        </span>
                    @else
                        <span class="flex items-center gap-1 text-xs text-red-700 font-semibold">
                            <span class="w-2 h-2 rounded-full bg-red-500" aria-hidden="true"></span>
                            مرفوض
                        </span>
                    @endif
                </div>
            </div>

            {{-- أزرار سريعة --}}
            <div class="pt-3 border-t border-gray-100 space-y-2">
                <a href="{{ route('businesses.show', $business->slug) }}"
                   target="_blank"
                   class="flex items-center justify-center gap-2 w-full py-2.5 border border-gray-200 hover:bg-gray-50 text-gray-700 text-sm font-semibold rounded-xl transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                    </svg>
                    عرض صفحة المتجر
                </a>
                <a href="{{ route('owner.profile.edit') }}"
                   class="flex items-center justify-center gap-2 w-full py-2.5 bg-primary-600 hover:bg-primary-700 text-white text-sm font-semibold rounded-xl transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                    تعديل بيانات المتجر
                </a>
            </div>
        </div>

    </div>

    {{-- ─── آخر التقييمات ─── --}}
    @if($business->reviews->isNotEmpty())
        <div class="mt-6 bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
            <div class="flex items-center justify-between mb-5">
                <h3 class="text-sm font-bold text-gray-800">آخر التقييمات</h3>
                <a href="{{ route('owner.reviews.index') }}"
                   class="text-xs text-primary-600 hover:text-primary-700 font-semibold transition-colors">
                    عرض الكل
                </a>
            </div>
            <div class="space-y-4">
                @foreach($business->reviews as $review)
                    <div class="flex items-start gap-3 pb-4 border-b border-gray-50 last:border-0 last:pb-0">
                        <div class="w-8 h-8 rounded-full bg-primary-100 flex items-center justify-center shrink-0">
                            <span class="text-xs font-bold text-primary-700">{{ mb_substr($review->user->name, 0, 1) }}</span>
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center gap-2 flex-wrap">
                                <span class="text-sm font-semibold text-gray-800">{{ $review->user->name }}</span>
                                <div class="flex gap-0.5" aria-label="تقييم {{ $review->rating }} من 5">
                                    @for($i = 1; $i <= 5; $i++)
                                        <svg class="w-3 h-3 {{ $i <= $review->rating ? 'text-amber-400' : 'text-gray-200' }}"
                                             fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                        </svg>
                                    @endfor
                                </div>
                                <span class="text-xs text-gray-400">{{ $review->created_at->diffForHumans() }}</span>
                            </div>
                            @if($review->comment)
                                <p class="text-sm text-gray-600 mt-1 line-clamp-2">{{ $review->comment }}</p>
                            @endif
                            @if(!$review->reply)
                                <a href="{{ route('owner.reviews.index') }}"
                                   class="text-xs text-primary-600 font-semibold mt-1 inline-block hover:underline">
                                    رد على هذا التقييم ←
                                </a>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const ctx = document.getElementById('viewsChart');
    if (!ctx) return;

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: @json($stats['chart']['labels']),
            datasets: [{
                label: 'المشاهدات',
                data: @json($stats['chart']['values']),
                borderColor: '#2563eb',
                backgroundColor: 'rgba(37, 99, 235, 0.1)',
                borderWidth: 2,
                fill: true,
                tension: 0.4,
                pointBackgroundColor: '#2563eb',
                pointRadius: 4,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { precision: 0, font: { family: 'Tajawal' } },
                    grid: { color: '#f1f5f9' },
                },
                x: {
                    ticks: { font: { family: 'Tajawal' } },
                    grid: { display: false },
                },
            },
        },
    });
});
</script>
@endpush
