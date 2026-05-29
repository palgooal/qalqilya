{{--
|--------------------------------------------------------------------------
| Categories Section — components/home/categories.blade.php
|--------------------------------------------------------------------------
| الوصف: شبكة التصنيفات الرئيسية مع عدد المتاجر في كل تصنيف
| Props:
|   $categories — Collection<Category>
|                 الحقول المتوقعة: id, name_ar, slug, icon, color, businesses_count
--}}

@props(['categories' => collect()])

<section class="py-14 bg-white" id="categories">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- رأس القسم --}}
        <div class="flex items-center justify-between mb-8">
            <div>
                <h2 class="text-2xl font-extrabold text-gray-900">تصفح حسب التصنيف</h2>
                <p class="text-sm text-gray-500 mt-1">اختر ما تبحث عنه من الفئات التالية</p>
            </div>
            <a href="{{ route('businesses.index') }}"
               class="text-sm font-semibold text-primary-600 hover:text-primary-700 transition-colors flex items-center gap-1">
                عرض الكل
                <svg class="w-4 h-4 rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </a>
        </div>

        {{-- شبكة التصنيفات --}}
        @if($categories->isNotEmpty())
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-4">
                @foreach($categories as $category)
                    <a
                        href="{{ route('categories.show', $category->slug) }}"
                        class="group flex flex-col items-center gap-3 p-5 bg-gray-50 hover:bg-primary-50 rounded-2xl border border-gray-100 hover:border-primary-200 transition-all duration-200 text-center"
                        title="{{ $category->name_ar }}"
                    >
                        {{-- أيقونة التصنيف --}}
                        <span class="text-3xl leading-none" role="img" aria-label="{{ $category->name_ar }}">
                            {{ $category->icon ?? '🏷️' }}
                        </span>

                        {{-- اسم التصنيف --}}
                        <span class="text-sm font-semibold text-gray-800 group-hover:text-primary-700 transition-colors leading-snug">
                            {{ $category->name_ar }}
                        </span>

                        {{-- عدد المتاجر --}}
                        @if(isset($category->businesses_count) && $category->businesses_count > 0)
                            <span class="text-xs text-gray-400 font-medium">
                                {{ $category->businesses_count }} منشأة
                            </span>
                        @endif
                    </a>
                @endforeach
            </div>

        {{-- حالة فارغة --}}
        @else
            <div class="text-center py-10 text-gray-400">
                <span class="text-4xl block mb-3" aria-hidden="true">🏷️</span>
                <p class="text-sm">لا توجد تصنيفات متاحة حالياً</p>
            </div>
        @endif

    </div>
</section>
