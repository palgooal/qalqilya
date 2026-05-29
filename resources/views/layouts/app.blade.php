<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'اسأل قلقيلية') — دليل الأعمال والخدمات</title>
    <meta name="description" content="@yield('description', 'دليل الأعمال والخدمات في مدينة قلقيلية — ابحث عن متاجر، مطاعم، وظائف، وخدمات قريبة منك.')">

    {{-- Open Graph --}}
    <meta property="og:title" content="@yield('title', 'اسأل قلقيلية')">
    <meta property="og:description" content="@yield('description', 'دليل الأعمال والخدمات في قلقيلية')">
    <meta property="og:image" content="@yield('og_image', asset('images/og-default.jpg'))">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:locale" content="ar_PS">

    {{-- Canonical --}}
    <link rel="canonical" href="{{ url()->current() }}">

    {{-- Google Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('styles')
</head>
<body class="min-h-screen flex flex-col font-sans antialiased">

    {{-- ===== NAVBAR ===== --}}
    <header
        x-data="{ open: false, scrolled: false }"
        x-init="window.addEventListener('scroll', () => { scrolled = window.scrollY > 10 })"
        :class="scrolled ? 'shadow-md bg-white' : 'bg-white'"
        class="sticky top-0 z-50 transition-shadow duration-200 border-b border-gray-100"
    >
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">

                {{-- الشعار --}}
                <a href="{{ route('home') }}" class="flex items-center gap-2 shrink-0">
                    <div class="w-9 h-9 bg-primary-600 rounded-xl flex items-center justify-center">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                    </div>
                    <span class="text-lg font-extrabold text-gray-900">اسأل <span class="text-primary-600">قلقيلية</span></span>
                </a>

                {{-- روابط رئيسية (Desktop) --}}
                <nav class="hidden md:flex items-center gap-1">
                    <a href="{{ route('businesses.index') }}"
                       class="px-4 py-2 rounded-lg text-sm font-medium text-gray-600 hover:text-primary-600 hover:bg-primary-50 transition-colors">
                        المتاجر
                    </a>
                    <a href="{{ route('jobs.index') }}"
                       class="px-4 py-2 rounded-lg text-sm font-medium text-gray-600 hover:text-primary-600 hover:bg-primary-50 transition-colors">
                        الوظائف
                    </a>
                    <a href="{{ route('businesses.index') }}#categories"
                       class="px-4 py-2 rounded-lg text-sm font-medium text-gray-600 hover:text-primary-600 hover:bg-primary-50 transition-colors">
                        التصنيفات
                    </a>
                </nav>

                {{-- أزرار Auth + CTA (Desktop) --}}
                <div class="hidden md:flex items-center gap-3">
                    @guest
                        <a href="{{ route('login') }}"
                           class="px-4 py-2 text-sm font-medium text-gray-600 hover:text-primary-600 transition-colors">
                            دخول
                        </a>
                        <a href="{{ route('register') }}"
                           class="px-4 py-2 text-sm font-semibold text-white bg-primary-600 hover:bg-primary-700 rounded-xl transition-colors">
                            تسجيل
                        </a>
                    @endguest

                    @auth
                        {{-- Owner/Admin Links --}}
                        @if(auth()->user()->hasRole(['business_owner', 'staff']))
                            <a href="{{ route('owner.dashboard') }}"
                               class="px-4 py-2 text-sm font-medium text-gray-600 hover:text-primary-600 transition-colors">
                                لوحتي
                            </a>
                        @endif
                        @if(auth()->user()->hasRole(['super_admin', 'city_admin']))
                            <a href="{{ route('admin.dashboard') }}"
                               class="px-4 py-2 text-sm font-medium text-gray-600 hover:text-primary-600 transition-colors">
                                الإدارة
                            </a>
                        @endif

                        {{-- User Dropdown --}}
                        <div class="relative" x-data="{ userMenu: false }">
                            <button @click="userMenu = !userMenu"
                                    class="flex items-center gap-2 px-3 py-2 rounded-xl hover:bg-gray-100 transition-colors">
                                <div class="w-8 h-8 bg-primary-100 rounded-full flex items-center justify-center">
                                    <span class="text-sm font-bold text-primary-700">
                                        {{ mb_substr(auth()->user()->name, 0, 1) }}
                                    </span>
                                </div>
                                <svg class="w-4 h-4 text-gray-500 transition-transform duration-200"
                                     :class="userMenu ? 'rotate-180' : ''"
                                     fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </button>

                            <div x-show="userMenu"
                                 x-transition:enter="transition ease-out duration-150"
                                 x-transition:enter-start="opacity-0 scale-95"
                                 x-transition:enter-end="opacity-100 scale-100"
                                 x-transition:leave="transition ease-in duration-100"
                                 x-transition:leave-start="opacity-100 scale-100"
                                 x-transition:leave-end="opacity-0 scale-95"
                                 @click.outside="userMenu = false"
                                 class="absolute left-0 mt-2 w-48 bg-white rounded-xl shadow-lg border border-gray-100 py-1 z-50"
                                 style="display:none;">
                                <div class="px-4 py-2 border-b border-gray-100">
                                    <p class="text-sm font-semibold text-gray-900 truncate">{{ auth()->user()->name }}</p>
                                    <p class="text-xs text-gray-500 truncate">{{ auth()->user()->email }}</p>
                                </div>
                                <a href="{{ route('profile.edit') }}"
                                   class="flex items-center gap-2 px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                    </svg>
                                    ملفي الشخصي
                                </a>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit"
                                            class="w-full flex items-center gap-2 px-4 py-2 text-sm text-red-600 hover:bg-red-50">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                                        </svg>
                                        تسجيل الخروج
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endauth

                    <a href="{{ route('businesses.create') }}"
                       class="px-4 py-2 text-sm font-semibold text-white bg-accent-600 hover:bg-accent-700 rounded-xl transition-colors">
                        سجّل منشأتك
                    </a>
                </div>

                {{-- زر القائمة (Mobile) --}}
                <button @click="open = !open"
                        class="md:hidden p-2 rounded-lg text-gray-600 hover:bg-gray-100 transition-colors">
                    <svg x-show="!open" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                    <svg x-show="open" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="display:none;">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>

            </div>
        </div>

        {{-- Mobile Menu --}}
        <div x-show="open"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 -translate-y-2"
             x-transition:enter-end="opacity-100 translate-y-0"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 translate-y-0"
             x-transition:leave-end="opacity-0 -translate-y-2"
             class="md:hidden border-t border-gray-100 bg-white"
             style="display:none;">
            <div class="px-4 py-3 space-y-1">
                <a href="{{ route('businesses.index') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-gray-700 hover:bg-primary-50 hover:text-primary-600 font-medium transition-colors">
                    🏪 المتاجر
                </a>
                <a href="{{ route('jobs.index') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-gray-700 hover:bg-primary-50 hover:text-primary-600 font-medium transition-colors">
                    💼 الوظائف
                </a>
                <a href="{{ route('businesses.index') }}#categories"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-gray-700 hover:bg-primary-50 hover:text-primary-600 font-medium transition-colors">
                    🏷️ التصنيفات
                </a>
            </div>
            <div class="px-4 py-3 border-t border-gray-100 space-y-2">
                @guest
                    <a href="{{ route('login') }}"
                       class="block w-full text-center py-2.5 px-4 rounded-xl border-2 border-primary-600 text-primary-600 font-semibold text-sm">
                        دخول
                    </a>
                    <a href="{{ route('register') }}"
                       class="block w-full text-center py-2.5 px-4 rounded-xl bg-primary-600 text-white font-semibold text-sm">
                        تسجيل حساب جديد
                    </a>
                @endguest
                @auth
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                                class="block w-full text-center py-2.5 px-4 rounded-xl border border-gray-200 text-gray-700 font-medium text-sm">
                            تسجيل الخروج
                        </button>
                    </form>
                @endauth
                <a href="{{ route('businesses.create') }}"
                   class="block w-full text-center py-2.5 px-4 rounded-xl bg-accent-600 text-white font-semibold text-sm">
                    سجّل منشأتك مجاناً
                </a>
            </div>
        </div>
    </header>

    {{-- ===== Flash Messages ===== --}}
    @if(session('success') || session('error') || session('warning'))
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-4" x-data="{ show: true }" x-show="show">
            @if(session('success'))
                <div class="flex items-center justify-between gap-3 bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-xl text-sm font-medium">
                    <div class="flex items-center gap-2">
                        <svg class="w-5 h-5 text-green-600 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                        </svg>
                        {{ session('success') }}
                    </div>
                    <button @click="show = false" class="text-green-600 hover:text-green-800 shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
            @endif
            @if(session('error'))
                <div class="flex items-center justify-between gap-3 bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-xl text-sm font-medium">
                    <div class="flex items-center gap-2">
                        <svg class="w-5 h-5 text-red-600 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                        </svg>
                        {{ session('error') }}
                    </div>
                    <button @click="show = false" class="text-red-600 hover:text-red-800 shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
            @endif
            @if(session('warning'))
                <div class="flex items-center justify-between gap-3 bg-amber-50 border border-amber-200 text-amber-800 px-4 py-3 rounded-xl text-sm font-medium">
                    <div class="flex items-center gap-2">
                        <svg class="w-5 h-5 text-amber-600 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                        </svg>
                        {{ session('warning') }}
                    </div>
                    <button @click="show = false" class="text-amber-600 hover:text-amber-800 shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
            @endif
        </div>
    @endif

    {{-- ===== MAIN CONTENT ===== --}}
    <main class="flex-1">
        @yield('content')
    </main>

    {{-- ===== FOOTER ===== --}}
    <footer class="bg-gray-900 text-gray-300 mt-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">

                {{-- الشعار والوصف --}}
                <div class="md:col-span-2 space-y-4">
                    <div class="flex items-center gap-2">
                        <div class="w-9 h-9 bg-primary-600 rounded-xl flex items-center justify-center">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                        </div>
                        <span class="text-xl font-extrabold text-white">اسأل <span class="text-primary-400">قلقيلية</span></span>
                    </div>
                    <p class="text-sm text-gray-400 leading-relaxed max-w-sm">
                        دليلك الرقمي لكل ما في مدينة قلقيلية — متاجر، خدمات، مطاعم، ووظائف في مكان واحد.
                    </p>
                    <p class="text-xs text-gray-500">قلقيلية — فلسطين 🇵🇸</p>
                </div>

                {{-- روابط سريعة --}}
                <div class="space-y-3">
                    <h3 class="text-sm font-semibold text-white uppercase tracking-wider">روابط سريعة</h3>
                    <ul class="space-y-2">
                        <li><a href="{{ route('businesses.index') }}" class="text-sm text-gray-400 hover:text-white transition-colors">المتاجر</a></li>
                        <li><a href="{{ route('jobs.index') }}" class="text-sm text-gray-400 hover:text-white transition-colors">الوظائف</a></li>
                        <li><a href="{{ route('businesses.create') }}" class="text-sm text-gray-400 hover:text-white transition-colors">سجّل منشأتك</a></li>
                        @guest
                            <li><a href="{{ route('login') }}" class="text-sm text-gray-400 hover:text-white transition-colors">تسجيل الدخول</a></li>
                        @endguest
                    </ul>
                </div>

                {{-- تواصل --}}
                <div class="space-y-3">
                    <h3 class="text-sm font-semibold text-white uppercase tracking-wider">تواصل معنا</h3>
                    <ul class="space-y-2">
                        <li>
                            <a href="https://wa.me/970599000000" target="_blank"
                               class="flex items-center gap-2 text-sm text-gray-400 hover:text-white transition-colors">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/>
                                    <path d="M11.999 0C5.373 0 0 5.373 0 12c0 2.117.554 4.1 1.523 5.828L.057 23.998l6.335-1.43A11.946 11.946 0 0012 24c6.627 0 12-5.373 12-12S18.627 0 12 0zm.001 21.818a9.818 9.818 0 01-5.302-1.546l-.38-.225-3.934.888.934-3.812-.247-.392A9.818 9.818 0 012.182 12c0-5.424 4.395-9.818 9.818-9.818 5.424 0 9.818 4.394 9.818 9.818 0 5.423-4.394 9.818-9.818 9.818z"/>
                                </svg>
                                واتساب
                            </a>
                        </li>
                        <li>
                            <a href="mailto:info@ask.qalqilya.ps"
                               class="flex items-center gap-2 text-sm text-gray-400 hover:text-white transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                </svg>
                                info@ask.qalqilya.ps
                            </a>
                        </li>
                    </ul>
                </div>

            </div>

            {{-- الحقوق --}}
            <div class="border-t border-gray-800 mt-10 pt-6 flex flex-col md:flex-row items-center justify-between gap-4">
                <p class="text-xs text-gray-500">© {{ date('Y') }} اسأل قلقيلية. جميع الحقوق محفوظة.</p>
                <div class="flex items-center gap-4">
                    <a href="#" class="text-xs text-gray-500 hover:text-gray-300 transition-colors">سياسة الخصوصية</a>
                    <a href="#" class="text-xs text-gray-500 hover:text-gray-300 transition-colors">شروط الاستخدام</a>
                </div>
            </div>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
