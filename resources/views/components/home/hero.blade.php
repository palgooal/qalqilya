{{--
|--------------------------------------------------------------------------
| Hero Section — components/home/hero.blade.php
|--------------------------------------------------------------------------
| الوصف: القسم الرئيسي العلوي — عنوان + شريط بحث + إحصائيات
| Props:
|   $stats — array ['businesses' => int, 'jobs' => int]
--}}

@props(['stats' => []])

<section class="relative bg-gradient-to-br from-primary-700 via-primary-800 to-primary-900 text-white overflow-hidden">

    {{-- زخرفة خلفية --}}
    <div class="absolute inset-0 pointer-events-none select-none" aria-hidden="true">
        <div class="absolute -top-24 -left-24 w-96 h-96 bg-white/5 rounded-full blur-3xl"></div>
        <div class="absolute bottom-0 right-0 w-64 h-64 bg-primary-600/30 rounded-full blur-2xl"></div>
    </div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 md:py-24">

        {{-- العنوان الرئيسي --}}
        <div class="text-center mb-10">
            <h1 class="text-3xl sm:text-4xl md:text-5xl font-extrabold leading-tight mb-4">
                كل ما تحتاجه في
                <span class="text-yellow-300"> قلقيلية</span>
                <br class="hidden sm:block">
                في مكان واحد
            </h1>
            <p class="text-primary-200 text-base sm:text-lg max-w-xl mx-auto">
                ابحث عن أي متجر، خدمة، أو وظيفة في مدينة قلقيلية بسهولة وسرعة.
            </p>
        </div>

        {{-- شريط البحث الرئيسي --}}
        <div class="max-w-2xl mx-auto mb-10">
            <form action="{{ route('businesses.index') }}" method="GET" role="search">
                <div class="flex items-center bg-white rounded-2xl shadow-xl overflow-hidden">
                    {{-- حقل البحث --}}
                    <div class="flex-1 flex items-center gap-3 px-5">
                        <svg class="w-5 h-5 text-gray-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                        <input
                            type="search"
                            name="q"
                            placeholder="ابحث عن متجر، خدمة، أو وظيفة..."
                            class="flex-1 py-4 text-gray-800 placeholder-gray-400 text-sm sm:text-base outline-none bg-transparent"
                            aria-label="ابحث في قلقيلية"
                            autocomplete="off"
                        >
                    </div>
                    {{-- زر البحث --}}
                    <button
                        type="submit"
                        class="m-2 px-6 py-3 bg-accent-600 hover:bg-accent-700 text-white font-semibold text-sm rounded-xl transition-colors shrink-0"
                    >
                        ابحث الآن
                    </button>
                </div>
            </form>
        </div>

        {{-- إحصائيات سريعة --}}
        @if(!empty($stats))
            <div class="flex flex-wrap items-center justify-center gap-6 text-center">
                @if(isset($stats['businesses']))
                    <div>
                        <span class="block text-2xl font-extrabold text-yellow-300">{{ number_format($stats['businesses']) }}+</span>
                        <span class="text-sm text-primary-200">منشأة مسجّلة</span>
                    </div>
                @endif
                @if(isset($stats['jobs']))
                    <div class="w-px h-8 bg-primary-600 hidden sm:block" aria-hidden="true"></div>
                    <div>
                        <span class="block text-2xl font-extrabold text-yellow-300">{{ number_format($stats['jobs']) }}+</span>
                        <span class="text-sm text-primary-200">وظيفة متاحة</span>
                    </div>
                @endif
                <div class="w-px h-8 bg-primary-600 hidden sm:block" aria-hidden="true"></div>
                <div>
                    <span class="block text-2xl font-extrabold text-yellow-300">قلقيلية 🇵🇸</span>
                    <span class="text-sm text-primary-200">المدينة</span>
                </div>
            </div>
        @endif

    </div>
</section>
