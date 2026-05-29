<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'لوحة الإدارة') — اسأل قلقيلية</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>

<body class="min-h-screen bg-gray-50 font-sans antialiased" x-data="{ sidebarOpen: false }">

    {{-- Overlay (Mobile) --}}
    <div x-show="sidebarOpen" @click="sidebarOpen = false" class="fixed inset-0 bg-black/40 z-20 lg:hidden"
        style="display:none;">
    </div>

    {{-- ===== ADMIN SIDEBAR ===== --}}
    <aside :class="sidebarOpen ? 'translate-x-0' : 'translate-x-full'"
        class="fixed top-0 right-0 h-full w-64 bg-gray-900 text-gray-300 z-30 flex flex-col transition-transform duration-300 lg:translate-x-0 lg:static lg:z-auto">
        {{-- شعار --}}
        <div class="flex items-center gap-3 px-5 py-4 border-b border-gray-700">
            <div class="w-8 h-8 bg-primary-600 rounded-lg flex items-center justify-center">
                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                </svg>
            </div>
            <div>
                <p class="text-sm font-bold text-white">اسأل قلقيلية</p>
                <p class="text-xs text-gray-500">لوحة الإدارة</p>
            </div>
        </div>

        {{-- Navigation --}}
        <nav class="flex-1 px-3 py-4 overflow-y-auto space-y-0.5">

            {{-- الرئيسية --}}
            <x-admin.nav-item route="admin.dashboard" label="لوحة التحكم" icon="home" />

            {{-- المتاجر --}}
            <p class="px-3 pt-4 pb-1 text-xs font-semibold text-gray-500 uppercase tracking-wider">المتاجر</p>
            <x-admin.nav-item route="admin.businesses.index" label="جميع المتاجر" />
            <x-admin.nav-item route="admin.businesses.pending" label="انتظار الاعتماد" :badge="$pendingCount ?? 0" />

            {{-- المستخدمون --}}
            <p class="px-3 pt-4 pb-1 text-xs font-semibold text-gray-500 uppercase tracking-wider">المستخدمون</p>
            <x-admin.nav-item route="admin.users.index" label="جميع المستخدمين" />

            {{-- المحتوى --}}
            <p class="px-3 pt-4 pb-1 text-xs font-semibold text-gray-500 uppercase tracking-wider">المحتوى</p>
            <x-admin.nav-item route="admin.categories.index" label="التصنيفات" />
            <x-admin.nav-item route="admin.reviews.index" label="التقييمات" :badge="$reportedReviews ?? 0" />

            {{-- التقارير --}}
            <p class="px-3 pt-4 pb-1 text-xs font-semibold text-gray-500 uppercase tracking-wider">التقارير</p>
            <x-admin.nav-item route="admin.reports.index" label="التقارير" />

        </nav>

        {{-- Footer --}}
        <div class="px-3 py-4 border-t border-gray-700 space-y-1">
            <a href="{{ route('home') }}"
                class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm text-gray-400 hover:bg-gray-800 hover:text-white transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                </svg>
                الموقع الرئيسي
            </a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                    class="w-full flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm text-red-400 hover:bg-red-900/30 hover:text-red-300 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                    </svg>
                    تسجيل الخروج
                </button>
            </form>
        </div>
    </aside>

    {{-- ===== MAIN AREA ===== --}}
    <div class="lg:mr-64 flex flex-col min-h-screen">

        {{-- Top Header --}}
        <header
            class="sticky top-0 z-10 bg-white border-b border-gray-200 px-4 sm:px-6 h-16 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <button @click="sidebarOpen = !sidebarOpen"
                    class="lg:hidden p-2 rounded-lg text-gray-500 hover:bg-gray-100">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
                <h1 class="text-base font-bold text-gray-900 lg:text-lg">@yield('page-title', 'لوحة الإدارة')</h1>
            </div>

            <div class="flex items-center gap-3">
                {{-- إشعارات --}}
                @if (($pendingCount ?? 0) > 0)
                    <a href="{{ route('admin.businesses.pending') }}"
                        class="relative p-2 text-gray-500 hover:bg-gray-100 rounded-lg transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                        </svg>
                        <span
                            class="absolute -top-0.5 -left-0.5 w-4 h-4 bg-red-500 text-white text-xs rounded-full flex items-center justify-center font-bold">
                            {{ $pendingCount }}
                        </span>
                    </a>
                @endif

                <span class="hidden sm:block text-sm text-gray-600">{{ auth()->user()->name }}</span>
                <div class="w-8 h-8 bg-primary-900 rounded-full flex items-center justify-center">
                    <span class="text-sm font-bold text-white">{{ mb_substr(auth()->user()->name, 0, 1) }}</span>
                </div>
            </div>
        </header>

        {{-- Flash Messages --}}
        @if (session('success') || session('error'))
            <div class="px-4 sm:px-6 pt-4" x-data="{ show: true }" x-show="show">
                @if (session('success'))
                    <div
                        class="flex items-center justify-between bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-xl text-sm font-medium">
                        <span>✅ {{ session('success') }}</span>
                        <button @click="show = false" class="text-green-600 ml-4">✕</button>
                    </div>
                @endif
                @if (session('error'))
                    <div
                        class="flex items-center justify-between bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-xl text-sm font-medium">
                        <span>❌ {{ session('error') }}</span>
                        <button @click="show = false" class="text-red-600 ml-4">✕</button>
                    </div>
                @endif
            </div>
        @endif

        {{-- Content --}}
        <main class="flex-1 p-4 sm:p-6">
            @yield('content')
        </main>

    </div>

    @stack('scripts')
</body>

</html>
