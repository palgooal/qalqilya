{{--
|--------------------------------------------------------------------------
| Auth Layout — layouts/auth.blade.php
|--------------------------------------------------------------------------
| Layout مخصص لصفحات المصادقة (دخول، تسجيل، كلمة مرور)
| تصميم: نصفان — يسار (شعار + رسالة)، يمين (النموذج)
| على الموبايل: النموذج فقط بخلفية بيضاء
--}}

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'تسجيل الدخول') — اسأل قلقيلية</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen font-sans antialiased bg-gray-50" x-data>

    <div class="min-h-screen flex">

        {{-- ─── الجانب الأيسر: Hero (Desktop فقط) ─── --}}
        <div class="hidden lg:flex lg:w-1/2 bg-gradient-to-br from-primary-700 via-primary-800 to-primary-900 relative overflow-hidden flex-col items-center justify-center p-12">

            {{-- زخرفة --}}
            <div class="absolute -top-20 -right-20 w-72 h-72 bg-white/5 rounded-full blur-3xl" aria-hidden="true"></div>
            <div class="absolute -bottom-20 -left-20 w-96 h-96 bg-primary-600/30 rounded-full blur-3xl" aria-hidden="true"></div>

            {{-- المحتوى --}}
            <div class="relative text-center text-white space-y-8 max-w-md">
                {{-- الشعار الكبير --}}
                <div class="flex flex-col items-center gap-4">
                    <div class="w-20 h-20 bg-white/20 backdrop-blur-sm rounded-3xl flex items-center justify-center shadow-xl">
                        <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0zM15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-3xl font-extrabold">اسأل قلقيلية</h1>
                        <p class="text-primary-200 text-sm mt-1">دليل الأعمال والخدمات المحلي</p>
                    </div>
                </div>

                {{-- رسالة ترحيب --}}
                <div class="space-y-3">
                    @yield('hero-text')
                </div>

                {{-- مميزات سريعة --}}
                <div class="space-y-3 text-right">
                    @foreach([
                        '🏪 تصفح مئات المتاجر والمنشآت',
                        '💼 ابحث عن وظائف في قلقيلية',
                        '⭐ شارك تجربتك عبر التقييمات',
                    ] as $feature)
                        <div class="flex items-center gap-3 text-sm text-primary-100">
                            <svg class="w-4 h-4 text-green-400 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                            </svg>
                            {{ $feature }}
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- ─── الجانب الأيمن: النموذج ─── --}}
        <div class="flex-1 flex flex-col justify-center px-6 py-12 sm:px-12 lg:px-16 xl:px-24">

            {{-- شعار للموبايل --}}
            <div class="lg:hidden text-center mb-8">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-2">
                    <div class="w-10 h-10 bg-primary-600 rounded-xl flex items-center justify-center">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0zM15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                    </div>
                    <span class="text-xl font-extrabold text-gray-900">اسأل <span class="text-primary-600">قلقيلية</span></span>
                </a>
            </div>

            <div class="w-full max-w-md mx-auto">
                @yield('form')
            </div>

            {{-- رابط العودة --}}
            <div class="mt-8 text-center">
                <a href="{{ route('home') }}" class="text-sm text-gray-400 hover:text-gray-600 transition-colors flex items-center justify-center gap-1">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                    العودة للموقع الرئيسي
                </a>
            </div>
        </div>

    </div>

</body>
</html>
