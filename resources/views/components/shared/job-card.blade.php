{{--
|--------------------------------------------------------------------------
| Job Card — components/shared/job-card.blade.php
|--------------------------------------------------------------------------
| الوصف: بطاقة الوظيفة — تُستخدم في الرئيسية وصفحة الوظائف
| Props:
|   $job — Model<Job>
|          الحقول المتوقعة:
|            id, title, job_type, salary_negotiable, salary_min, salary_max
|            salary_currency, expires_at, created_at, is_featured
|            business.name_ar, business.slug, business.logo, business.area
--}}

@props(['job'])

@php
    {{-- ترجمة نوع الدوام --}}
    $jobTypeLabels = [
        'full_time'  => ['label' => 'دوام كامل',  'color' => 'bg-blue-100 text-blue-700'],
        'part_time'  => ['label' => 'دوام جزئي',  'color' => 'bg-purple-100 text-purple-700'],
        'freelance'  => ['label' => 'عمل حر',     'color' => 'bg-orange-100 text-orange-700'],
        'internship' => ['label' => 'تدريب',      'color' => 'bg-teal-100 text-teal-700'],
    ];
    $typeInfo = $jobTypeLabels[$job->job_type] ?? ['label' => $job->job_type, 'color' => 'bg-gray-100 text-gray-700'];

    {{-- صياغة الراتب --}}
    $salaryText = 'قابل للتفاوض';
    if (!$job->salary_negotiable && $job->salary_min) {
        $currency = $job->salary_currency ?? 'ILS';
        $salaryText = $job->salary_max
            ? "{$job->salary_min}–{$job->salary_max} {$currency}"
            : "من {$job->salary_min} {$currency}";
    }

    {{-- أيام متبقية --}}
    $daysLeft = now()->diffInDays($job->expires_at, false);
@endphp

<article
    class="group bg-white rounded-2xl border border-gray-100 shadow-sm hover:shadow-md transition-all duration-200 p-5 flex gap-4"
    aria-label="وظيفة: {{ $job->title }}"
>
    {{-- شعار الشركة --}}
    <div class="shrink-0">
        <div class="w-12 h-12 rounded-xl overflow-hidden bg-gray-100 flex items-center justify-center border border-gray-200">
            @if($job->business->logo)
                <img
                    src="{{ Storage::url($job->business->logo) }}"
                    alt="شعار {{ $job->business->name_ar }}"
                    class="w-full h-full object-cover"
                    loading="lazy"
                >
            @else
                <span class="text-2xl" aria-hidden="true">🏢</span>
            @endif
        </div>
    </div>

    {{-- محتوى الوظيفة --}}
    <div class="flex-1 min-w-0 space-y-2">

        {{-- العنوان والشارة --}}
        <div class="flex items-start gap-2 flex-wrap">
            <a href="{{ route('jobs.show', $job->id) }}"
               class="text-sm font-bold text-gray-900 hover:text-primary-600 transition-colors leading-snug flex-1">
                {{ $job->title }}
            </a>
            @if($job->is_featured)
                <span class="text-xs px-2 py-0.5 bg-amber-100 text-amber-700 font-semibold rounded-full shrink-0">مميزة</span>
            @endif
        </div>

        {{-- اسم الشركة والموقع --}}
        <div class="flex items-center gap-3 text-xs text-gray-500 flex-wrap">
            <a href="{{ route('businesses.show', $job->business->slug) }}"
               class="font-medium text-gray-700 hover:text-primary-600 transition-colors">
                {{ $job->business->name_ar }}
            </a>
            @if($job->business->area)
                <span class="flex items-center gap-1">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                    </svg>
                    {{ $job->business->area }}
                </span>
            @endif
        </div>

        {{-- شارات: نوع الدوام، الراتب، الوقت --}}
        <div class="flex items-center gap-2 flex-wrap">
            <span class="text-xs px-2.5 py-1 rounded-full font-medium {{ $typeInfo['color'] }}">
                {{ $typeInfo['label'] }}
            </span>
            <span class="text-xs text-gray-500 flex items-center gap-1">
                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                {{ $salaryText }}
            </span>

            {{-- تنبيه إذا كانت الوظيفة ستنتهي قريباً --}}
            @if($daysLeft >= 0 && $daysLeft <= 3)
                <span class="text-xs text-red-600 font-medium">
                    {{ $daysLeft == 0 ? 'ينتهي اليوم' : "ينتهي خلال {$daysLeft} أيام" }}
                </span>
            @else
                <span class="text-xs text-gray-400">
                    منذ {{ $job->created_at->diffForHumans() }}
                </span>
            @endif
        </div>

    </div>

    {{-- زر التقديم --}}
    <div class="shrink-0 flex flex-col justify-center">
        <a href="{{ route('jobs.show', $job->id) }}"
           class="px-4 py-2 text-xs font-semibold text-white bg-accent-600 hover:bg-accent-700 rounded-xl transition-colors whitespace-nowrap">
            تقديم
        </a>
    </div>

</article>
