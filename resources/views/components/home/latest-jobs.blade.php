{{--
|--------------------------------------------------------------------------
| Latest Jobs — components/home/latest-jobs.blade.php
|--------------------------------------------------------------------------
| الوصف: قسم آخر الوظائف المنشورة في الصفحة الرئيسية
| Props:
|   $jobs — Collection<Job> (status=active, لم تنته بعد)
--}}

@props(['jobs' => collect()])

<section class="py-14 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- رأس القسم --}}
        <div class="flex items-center justify-between mb-8">
            <div>
                <h2 class="text-2xl font-extrabold text-gray-900">
                    <span aria-hidden="true">💼</span>
                    أحدث الوظائف
                </h2>
                <p class="text-sm text-gray-500 mt-1">فرص عمل جديدة في قلقيلية</p>
            </div>
            <a href="{{ route('jobs.index') }}"
               class="text-sm font-semibold text-primary-600 hover:text-primary-700 transition-colors flex items-center gap-1">
                كل الوظائف
                <svg class="w-4 h-4 rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </a>
        </div>

        {{-- قائمة الوظائف --}}
        @if($jobs->isNotEmpty())
            <div class="space-y-4">
                @foreach($jobs as $job)
                    <x-shared.job-card :job="$job" />
                @endforeach
            </div>

            {{-- زر عرض المزيد --}}
            <div class="text-center mt-8">
                <a href="{{ route('jobs.index') }}"
                   class="inline-flex items-center gap-2 px-6 py-3 border-2 border-primary-600 text-primary-600 hover:bg-primary-600 hover:text-white font-semibold text-sm rounded-xl transition-all duration-200">
                    تصفح جميع الوظائف
                    <svg class="w-4 h-4 rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </a>
            </div>

        {{-- حالة فارغة --}}
        @else
            <div class="text-center py-12 text-gray-400">
                <span class="text-5xl block mb-3" aria-hidden="true">💼</span>
                <p class="text-sm">لا توجد وظائف متاحة حالياً</p>
                <p class="text-xs mt-1">تحقق لاحقاً — يتم إضافة وظائف باستمرار</p>
            </div>
        @endif

    </div>
</section>
