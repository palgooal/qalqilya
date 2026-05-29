{{--
|--------------------------------------------------------------------------
| التقارير — admin/reports/index.blade.php
|--------------------------------------------------------------------------
--}}

@extends('layouts.admin')

@section('title', 'التقارير')
@section('page-title', 'التقارير والإحصائيات')

@php $pendingCount = \App\Models\Business::where('status','pending')->count(); @endphp

@section('content')

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

    {{-- ─── توزيع المتاجر حسب التصنيف ─── --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
        <h3 class="text-sm font-bold text-gray-800 mb-5">توزيع المتاجر حسب التصنيف</h3>
        <div class="space-y-3">
            @php $maxCount = $byCategory->max('count') ?: 1; @endphp
            @foreach($byCategory as $item)
                <div>
                    <div class="flex items-center justify-between mb-1">
                        <span class="text-sm text-gray-700">{{ $item->icon }} {{ $item->name_ar }}</span>
                        <span class="text-sm font-bold text-gray-800">{{ $item->count }}</span>
                    </div>
                    <div class="h-2 bg-gray-100 rounded-full overflow-hidden">
                        <div class="h-full bg-primary-500 rounded-full transition-all duration-500"
                             style="width: {{ ($item->count / $maxCount) * 100 }}%"></div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    {{-- ─── توزيع المتاجر حسب المنطقة ─── --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
        <h3 class="text-sm font-bold text-gray-800 mb-5">توزيع المتاجر حسب المنطقة</h3>
        <div class="space-y-3">
            @php $maxArea = $byArea->max('count') ?: 1; @endphp
            @foreach($byArea as $item)
                <div>
                    <div class="flex items-center justify-between mb-1">
                        <span class="text-sm text-gray-700">{{ $item->area }}</span>
                        <span class="text-sm font-bold text-gray-800">{{ $item->count }}</span>
                    </div>
                    <div class="h-2 bg-gray-100 rounded-full overflow-hidden">
                        <div class="h-full bg-secondary-500 rounded-full"
                             style="width: {{ ($item->count / $maxArea) * 100 }}%"></div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    {{-- ─── نمو التسجيلات الشهري ─── --}}
    <div class="lg:col-span-2 bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
        <h3 class="text-sm font-bold text-gray-800 mb-5">نمو التسجيلات — آخر 12 شهر</h3>
        <div class="relative h-52">
            <canvas id="growthChart"></canvas>
        </div>
    </div>

</div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    new Chart(document.getElementById('growthChart'), {
        type: 'line',
        data: {
            labels: @json($monthlyGrowth->pluck('month')),
            datasets: [{
                label: 'متجر جديد',
                data: @json($monthlyGrowth->pluck('count')),
                borderColor: '#2563eb',
                backgroundColor: 'rgba(37,99,235,0.08)',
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
                y: { beginAtZero: true, ticks: { precision: 0, font: { family: 'Tajawal' } }, grid: { color: '#f1f5f9' } },
                x: { ticks: { font: { family: 'Tajawal' } }, grid: { display: false } },
            },
        },
    });
});
</script>
@endpush
