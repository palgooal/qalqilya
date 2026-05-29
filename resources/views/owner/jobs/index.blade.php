{{--
|--------------------------------------------------------------------------
| إدارة الوظائف — owner/jobs/index.blade.php
|--------------------------------------------------------------------------
--}}

@extends('layouts.owner', ['business' => $business])

@section('title', 'الوظائف')
@section('page-title', 'إدارة الوظائف')

@section('content')

    <div class="flex items-center justify-between mb-6">
        <p class="text-sm text-gray-500">
            الباقة الحالية تسمح بـ
            <strong>{{ config("qalqilya.plans.{$business->plan}.jobs") === PHP_INT_MAX ? 'غير محدود' : config("qalqilya.plans.{$business->plan}.jobs") }}</strong>
            وظيفة نشطة
        </p>
        <a href="{{ route('owner.jobs.create') }}"
           class="flex items-center gap-2 px-4 py-2.5 bg-accent-600 hover:bg-accent-700 text-white text-sm font-semibold rounded-xl transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            نشر وظيفة جديدة
        </a>
    </div>

    @if($jobs->isEmpty())
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-16 text-center text-gray-400">
            <span class="text-5xl block mb-3" aria-hidden="true">💼</span>
            <p class="text-sm font-medium text-gray-600">لم تنشر أي وظيفة بعد</p>
            <a href="{{ route('owner.jobs.create') }}" class="mt-3 inline-block text-sm text-primary-600 font-semibold hover:underline">
                انشر أول وظيفة الآن
            </a>
        </div>
    @else
        <div class="space-y-3">
            @foreach($jobs as $job)
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 flex items-center justify-between gap-4 flex-wrap">
                    <div class="min-w-0 flex-1">
                        <div class="flex items-center gap-2 flex-wrap">
                            <p class="text-sm font-bold text-gray-900">{{ $job->title }}</p>
                            <span class="px-2 py-0.5 text-xs rounded-full font-medium
                                {{ $job->status === 'active' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500' }}">
                                {{ $job->status === 'active' ? 'نشطة' : ($job->status === 'closed' ? 'مغلقة' : 'مسودة') }}
                            </span>
                            @if($job->is_featured)
                                <span class="px-2 py-0.5 text-xs bg-amber-100 text-amber-700 rounded-full font-medium">مميزة</span>
                            @endif
                        </div>
                        <div class="flex items-center gap-4 mt-1 text-xs text-gray-400">
                            <span>{{ $job->job_type_label }}</span>
                            <span>{{ $job->applications_count }} طلب تقديم</span>
                            <span>تنتهي {{ \Carbon\Carbon::parse($job->expires_at)->format('Y/m/d') }}</span>
                        </div>
                    </div>
                    <div class="flex items-center gap-2 shrink-0">
                        <a href="{{ route('owner.jobs.applications', $job->id) }}"
                           class="px-3 py-1.5 text-xs font-semibold text-primary-600 border border-primary-200 hover:bg-primary-50 rounded-lg transition-colors">
                            الطلبات ({{ $job->applications_count }})
                        </a>
                        <a href="{{ route('owner.jobs.edit', $job->id) }}"
                           class="px-3 py-1.5 text-xs font-semibold text-gray-600 border border-gray-200 hover:bg-gray-50 rounded-lg transition-colors">
                            تعديل
                        </a>
                        <form method="POST" action="{{ route('owner.jobs.destroy', $job->id) }}"
                              onsubmit="return confirm('هل تريد حذف هذه الوظيفة؟')">
                            @csrf @method('DELETE')
                            <button type="submit" class="px-3 py-1.5 text-xs font-semibold text-red-600 border border-red-200 hover:bg-red-50 rounded-lg transition-colors">
                                حذف
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach

            <div class="mt-6">{{ $jobs->links('components.shared.pagination') }}</div>
        </div>
    @endif

@endsection
