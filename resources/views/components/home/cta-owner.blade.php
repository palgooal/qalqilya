{{--
|--------------------------------------------------------------------------
| CTA Owner — components/home/cta-owner.blade.php
|--------------------------------------------------------------------------
| الوصف: قسم دعوة أصحاب الأعمال لتسجيل منشآتهم
| لا props — محتوى ثابت
--}}

<section class="py-16 bg-gradient-to-br from-primary-600 to-primary-800 text-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">

        {{-- الأيقونة --}}
        <div class="w-16 h-16 bg-white/10 rounded-2xl flex items-center justify-center mx-auto mb-6" aria-hidden="true">
            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
            </svg>
        </div>

        {{-- العنوان --}}
        <h2 class="text-2xl sm:text-3xl font-extrabold mb-4">
            هل أنت صاحب منشأة في قلقيلية؟
        </h2>
        <p class="text-primary-200 text-base sm:text-lg max-w-xl mx-auto mb-8 leading-relaxed">
            سجّل منشأتك مجاناً وأوصل لآلاف العملاء المحليين. التسجيل سريع ولا يأخذ أكثر من دقيقتين.
        </p>

        {{-- المميزات --}}
        <div class="flex flex-wrap justify-center gap-6 mb-10 text-sm text-primary-200">
            <span class="flex items-center gap-2">
                <svg class="w-4 h-4 text-green-400 shrink-0" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                </svg>
                تسجيل مجاني
            </span>
            <span class="flex items-center gap-2">
                <svg class="w-4 h-4 text-green-400 shrink-0" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                </svg>
                صفحة احترافية
            </span>
            <span class="flex items-center gap-2">
                <svg class="w-4 h-4 text-green-400 shrink-0" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                </svg>
                ظهور في نتائج البحث
            </span>
            <span class="flex items-center gap-2">
                <svg class="w-4 h-4 text-green-400 shrink-0" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                </svg>
                لوحة تحكم سهلة
            </span>
        </div>

        {{-- أزرار CTA --}}
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="{{ route('businesses.create') }}"
               class="px-8 py-3.5 bg-accent-600 hover:bg-accent-700 text-white font-bold text-base rounded-xl transition-colors shadow-lg shadow-accent-900/30">
                سجّل منشأتك مجاناً
            </a>
            <a href="{{ route('businesses.index') }}"
               class="px-8 py-3.5 bg-white/10 hover:bg-white/20 text-white font-semibold text-base rounded-xl transition-colors border border-white/20">
                تصفح المنشآت أولاً
            </a>
        </div>

    </div>
</section>
