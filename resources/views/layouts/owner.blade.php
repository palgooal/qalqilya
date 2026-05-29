<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'لوحة التحكم') — اسأل قلقيلية</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="min-h-screen bg-gray-50 font-sans antialiased" x-data="{ sidebarOpen: false }">

    {{-- ===== SIDEBAR ===== --}}
    {{-- Overlay (Mobile) --}}
    <div x-show="sidebarOpen"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         @click="sidebarOpen = false"
         class="fixed inset-0 bg-black/40 z-20 lg:hidden"
         style="display:none;">
    </div>

    <aside
        :class="sidebarOpen ? 'translate-x-0' : 'translate-x-full'"
        class="fixed top-0 right-0 h-full w-64 bg-white border-l border-gray-200 z-30 flex flex-col transition-transform duration-300 lg:translate-x-0 lg:static lg:z-auto"
    >
        {{-- شعار --}}
        <div class="flex items-center gap-3 px-5 py-4 border-b border-gray-100">
            <div class="w-8 h-8 bg-primary-600 rounded-lg flex items-center justify-center">
                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
            </div>
            <div>
                <p class="text-sm font-bold text-gray-900">اسأل قلقيلية</p>
                <p class="text-xs text-gray-500">لوحة المتجر</p>
            </div>
        </div>

        {{-- معلومات المتجر --}}
        @if(isset($business))
            <div class="px-5 py-4 border-b border-gray-100 bg-primary-50">
                <p class="text-sm font-bold text-primary-900 truncate">{{ $business->name_ar }}</p>
                <div class="flex items-center gap-1 mt-1">
                    @if($business->status === 'approved')
                        <span class="inline-flex items-center gap-1 text-xs text-green-700 font-medium">
                            <span class="w-1.5 h-1.5 rounded-full bg-green-500 inline-block"></span> معتمد
                        </span>
                    @elseif($business->status === 'pending')
                        <span class="inline-flex items-center gap-1 text-xs text-amber-700 font-medium">
                            <span class="w-1.5 h-1.5 rounded-full bg-amber-500 inline-block"></span> قيد المراجعة
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1 text-xs text-red-700 font-medium">
                            <span class="w-1.5 h-1.5 rounded-full bg-red-500 inline-block"></span> معلق
                        </span>
                    @endif
                    <span class="text-xs text-gray-400 mr-2">{{ $business->plan_label ?? 'مجاني' }}</span>
                </div>
            </div>
        @endif

        {{-- Navigation --}}
        <nav class="flex-1 px-3 py-4 overflow-y-auto space-y-1">

            @php
                $ownerNav = [
                    ['route' => 'owner.dashboard',        'icon' => 'chart-bar',   'label' => 'الإحصائيات'],
                    ['route' => 'owner.profile.edit',     'icon' => 'store',       'label' => 'بيانات المتجر'],
                    ['route' => 'owner.gallery.index',    'icon' => 'photo',       'label' => 'معرض الصور'],
                    ['route' => 'owner.jobs.index',       'icon' => 'briefcase',   'label' => 'الوظائف'],
                    ['route' => 'owner.reviews.index',    'icon' => 'star',        'label' => 'التقييمات'],
                    ['route' => 'owner.subscription',     'icon' => 'credit-card', 'label' => 'الباقة'],
                ];
            @endphp

            @foreach($ownerNav as $item)
                <a href="{{ route($item['route']) }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-colors
                          {{ request()->routeIs($item['route']) || request()->routeIs($item['route'].'.*')
                             ? 'bg-primary-600 text-white shadow-sm'
                             : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900' }}">
                    <x-owner-icon :name="$item['icon']" class="w-5 h-5 shrink-0"/>
                    {{ $item['label'] }}
                </a>
            @endforeach

        </nav>

        {{-- Footer Sidebar --}}
        <div class="px-3 py-4 border-t border-gray-100 space-y-1">
            <a href="{{ route('home') }}"
               class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium text-gray-600 hover:bg-gray-100 transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                </svg>
                الموقع الرئيسي
            </a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                        class="w-full flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium text-red-600 hover:bg-red-50 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                    </svg>
                    تسجيل الخروج
                </button>
            </form>
        </div>
    </aside>

    {{-- ===== MAIN AREA ===== --}}
    <div class="lg:mr-64 flex flex-col min-h-screen">

        {{-- Top Header --}}
        <header class="sticky top-0 z-10 bg-white border-b border-gray-200 px-4 sm:px-6 h-16 flex items-center justify-between">
            {{-- Mobile menu toggle --}}
            <button @click="sidebarOpen = !sidebarOpen" class="lg:hidden p-2 rounded-lg text-gray-500 hover:bg-gray-100">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>

            {{-- Page Title --}}
            <h1 class="text-base font-bold text-gray-900 lg:text-lg">@yield('page-title', 'لوحة التحكم')</h1>

            {{-- User --}}
            <div class="flex items-center gap-3">
                <span class="hidden sm:block text-sm text-gray-600">{{ auth()->user()->name }}</span>
                <div class="w-8 h-8 bg-primary-100 rounded-full flex items-center justify-center">
                    <span class="text-sm font-bold text-primary-700">{{ mb_substr(auth()->user()->name, 0, 1) }}</span>
                </div>
            </div>
        </header>

        {{-- Flash Messages --}}
        @if(session('success') || session('error') || session('warning'))
            <div class="px-4 sm:px-6 pt-4" x-data="{ show: true }" x-show="show">
                @if(session('success'))
                    <div class="flex items-center justify-between bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-xl text-sm font-medium">
                        <span>✅ {{ session('success') }}</span>
                        <button @click="show = false" class="text-green-600 hover:text-green-800 ml-4">✕</button>
                    </div>
                @endif
                @if(session('error'))
                    <div class="flex items-center justify-between bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-xl text-sm font-medium">
                        <span>❌ {{ session('error') }}</span>
                        <button @click="show = false" class="text-red-600 hover:text-red-800 ml-4">✕</button>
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
