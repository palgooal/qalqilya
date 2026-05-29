{{--
|--------------------------------------------------------------------------
| Admin Dashboard — admin/dashboard/index.blade.php
|--------------------------------------------------------------------------
| المتحكم : Admin\DashboardController@index
--}}

@extends('layouts.admin')

@section('title', 'لوحة الإدارة')
@section('page-title', 'لوحة التحكم')

@php
    // تمرير عدد المتاجر المعلقة للـ layout (للـ badge في Sidebar)
    $pendingCount    = $stats['pending_businesses'];
    $reportedReviews = $stats['reported_reviews'];
@endphp

@section('content')

    {{-- ─── بطاقات الإحصائيات ─── --}}
    <div class="grid grid-cols-2 lg:grid-cols-3 xl:grid-cols-6 gap-4 mb-8">

        <x-admin.stat-card label="إجمالي المتاجر"     :value="number_format($stats['total_businesses'])"    color="blue"   icon="store"/>
        <x-admin.stat-card label="معتمدة"              :value="number_format($stats['approved_businesses'])" color="green"  icon="check"/>
        <x-admin.stat-card label="بانتظار الاعتماد"    :value="number_format($stats['pending_businesses'])"  color="amber"  icon="clock"
                           :alert="$stats['pending_businesses'] > 0"/>
        <x-admin.stat-card label="المستخدمون"          :value="number_format($stats['total_users'])"         color="indigo" icon="users"/>
        <x-admin.stat-card label="التقييمات"           :value="number_format($stats['total_reviews'])"       color="purple" icon="star"/>
        <x-admin.stat-card label="بلاغات معلقة"        :value="number_format($stats['reported_reviews'])"    color="red"    icon="flag"
                           :alert="$stats['reported_reviews'] > 0"/>

    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- ─── Chart المتاجر الجديدة ─── --}}
        <div class="lg:col-span-2 bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
            <h3 class="text-sm font-bold text-gray-800 mb-4">
                تسجيلات المتاجر — آخر 30 يوم
            </h3>
            <div class="relative h-52">
                <canvas id="registrationsChart" aria-label="مخطط تسجيلات المتاجر"></canvas>
            </div>
        </div>

        {{-- ─── إجراءات سريعة ─── --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
            <h3 class="text-sm font-bold text-gray-800 mb-4">إجراءات سريعة</h3>
            <div class="space-y-2">
                <a href="{{ route('admin.businesses.pending') }}"
                   class="flex items-center justify-between px-4 py-3 bg-amber-50 hover:bg-amber-100 text-amber-800 rounded-xl transition-colors text-sm font-semibold">
                    <span>⏳ اعتماد المتاجر المعلقة</span>
                    @if($stats['pending_businesses'] > 0)
                        <span class="w-6 h-6 bg-amber-500 text-white text-xs rounded-full flex items-center justify-center font-bold">
                            {{ $stats['pending_businesses'] }}
                        </span>
                    @endif
                </a>
                <a href="{{ route('admin.reviews.index') }}"
                   class="flex items-center justify-between px-4 py-3 bg-red-50 hover:bg-red-100 text-red-800 rounded-xl transition-colors text-sm font-semibold">
                    <span>🚩 مراجعة البلاغات</span>
                    @if($stats['reported_reviews'] > 0)
                        <span class="w-6 h-6 bg-red-500 text-white text-xs rounded-full flex items-center justify-center font-bold">
                            {{ $stats['reported_reviews'] }}
                        </span>
                    @endif
                </a>
                <a href="{{ route('admin.users.index') }}"
                   class="flex items-center px-4 py-3 bg-gray-50 hover:bg-gray-100 text-gray-700 rounded-xl transition-colors text-sm font-semibold">
                    👥 إدارة المستخدمين
                </a>
                <a href="{{ route('admin.categories.index') }}"
                   class="flex items-center px-4 py-3 bg-gray-50 hover:bg-gray-100 text-gray-700 rounded-xl transition-colors text-sm font-semibold">
                    🏷️ إدارة التصنيفات
                </a>
                <a href="{{ route('admin.reports.index') }}"
                   class="flex items-center px-4 py-3 bg-gray-50 hover:bg-gray-100 text-gray-700 rounded-xl transition-colors text-sm font-semibold">
                    📊 التقارير
                </a>
            </div>
        </div>

    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mt-6">

        {{-- ─── المتاجر المعلقة ─── --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm">
            <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100">
                <h3 class="text-sm font-bold text-gray-800">آخر المتاجر المعلقة</h3>
                <a href="{{ route('admin.businesses.pending') }}"
                   class="text-xs text-primary-600 hover:text-primary-700 font-semibold">
                    عرض الكل
                </a>
            </div>
            @if($pendingBusinesses->isEmpty())
                <p class="text-sm text-gray-400 text-center py-8">✅ لا توجد متاجر بانتظار الاعتماد</p>
            @else
                <div class="divide-y divide-gray-50">
                    @foreach($pendingBusinesses as $biz)
                        <div class="flex items-center justify-between px-6 py-3 hover:bg-gray-50 transition-colors">
                            <div class="min-w-0 flex-1">
                                <p class="text-sm font-semibold text-gray-900 truncate">{{ $biz->name_ar }}</p>
                                <p class="text-xs text-gray-400">
                                    {{ $biz->owner?->name }} · {{ $biz->created_at->diffForHumans() }}
                                </p>
                            </div>
                            <a href="{{ route('admin.businesses.show', $biz->id) }}"
                               class="ms-3 px-3 py-1.5 bg-primary-600 hover:bg-primary-700 text-white text-xs font-semibold rounded-lg transition-colors shrink-0">
                                مراجعة
                            </a>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- ─── آخر المستخدمين ─── --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm">
            <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100">
                <h3 class="text-sm font-bold text-gray-800">آخر المستخدمين</h3>
                <a href="{{ route('admin.users.index') }}"
                   class="text-xs text-primary-600 hover:text-primary-700 font-semibold">
                    عرض الكل
                </a>
            </div>
            <div class="divide-y divide-gray-50">
                @foreach($latestUsers as $user)
                    <div class="flex items-center gap-3 px-6 py-3 hover:bg-gray-50 transition-colors">
                        <div class="w-8 h-8 bg-primary-100 rounded-full flex items-center justify-center shrink-0">
                            <span class="text-xs font-bold text-primary-700">{{ mb_substr($user->name, 0, 1) }}</span>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-semibold text-gray-900 truncate">{{ $user->name }}</p>
                            <p class="text-xs text-gray-400 truncate">{{ $user->email }}</p>
                        </div>
                        <span class="text-xs text-gray-400">{{ $user->created_at->diffForHumans() }}</span>
                    </div>
                @endforeach
            </div>
        </div>

    </div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    new Chart(document.getElementById('registrationsChart'), {
        type: 'bar',
        data: {
            labels: @json($chartData['labels']),
            datasets: [{
                label: 'متجر جديد',
                data: @json($chartData['values']),
                backgroundColor: 'rgba(37, 99, 235, 0.15)',
                borderColor: '#2563eb',
                borderWidth: 1.5,
                borderRadius: 6,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                y: { beginAtZero: true, ticks: { precision: 0, font: { family: 'Tajawal' } }, grid: { color: '#f1f5f9' } },
                x: { ticks: { font: { family: 'Tajawal' }, maxTicksLimit: 10 }, grid: { display: false } },
            },
        },
    });
});
</script>
@endpush
