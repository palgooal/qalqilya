{{--
|--------------------------------------------------------------------------
| صفحة تسجيل الدخول — auth/login.blade.php
|--------------------------------------------------------------------------
| المتحكم : AuthController@showLogin / @login
| المسار  : GET|POST /login
--}}

@extends('layouts.auth')

@section('title', 'تسجيل الدخول')

@section('hero-text')
    <p class="text-xl font-bold text-white">مرحباً بعودتك!</p>
    <p class="text-primary-200 leading-relaxed">
        سجّل دخولك للوصول إلى لوحة تحكمك، إدارة متجرك، ومتابعة تقييماتك.
    </p>
@endsection

@section('form')

    {{-- العنوان --}}
    <div class="mb-8">
        <h2 class="text-2xl font-extrabold text-gray-900">تسجيل الدخول</h2>
        <p class="text-sm text-gray-500 mt-1">
            ليس لديك حساب؟
            <a href="{{ route('register') }}" class="text-primary-600 font-semibold hover:text-primary-700 transition-colors">
                سجّل الآن مجاناً
            </a>
        </p>
    </div>

    {{-- رسالة خطأ عامة --}}
    @if($errors->has('email') || session('error'))
        <div class="mb-5 flex items-start gap-3 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-sm">
            <svg class="w-5 h-5 shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
            </svg>
            <span>{{ $errors->first('email') ?: session('error') }}</span>
        </div>
    @endif

    {{-- النموذج --}}
    <form method="POST" action="{{ route('login') }}" x-data="{ loading: false }" @submit="loading = true">
        @csrf

        <div class="space-y-5">

            {{-- البريد الإلكتروني --}}
            <div>
                <label for="email" class="block text-sm font-semibold text-gray-700 mb-1.5">
                    البريد الإلكتروني
                </label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    required
                    autocomplete="email"
                    autofocus
                    placeholder="example@email.com"
                    class="w-full px-4 py-3 border {{ $errors->has('email') ? 'border-red-400 bg-red-50' : 'border-gray-200' }}
                           rounded-xl text-sm text-gray-800 placeholder-gray-400
                           focus:outline-none focus:border-primary-500 focus:ring-2 focus:ring-primary-100 transition-all"
                    dir="ltr"
                >
            </div>

            {{-- كلمة المرور --}}
            <div x-data="{ show: false }">
                <div class="flex items-center justify-between mb-1.5">
                    <label for="password" class="block text-sm font-semibold text-gray-700">
                        كلمة المرور
                    </label>
                    <a href="{{ route('password.request') }}"
                       class="text-xs text-primary-600 hover:text-primary-700 font-medium transition-colors">
                        نسيت كلمة المرور؟
                    </a>
                </div>
                <div class="relative">
                    <input
                        :type="show ? 'text' : 'password'"
                        id="password"
                        name="password"
                        required
                        autocomplete="current-password"
                        placeholder="••••••••"
                        class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm text-gray-800 placeholder-gray-400
                               focus:outline-none focus:border-primary-500 focus:ring-2 focus:ring-primary-100 transition-all pe-11"
                        dir="ltr"
                    >
                    {{-- زر إظهار/إخفاء --}}
                    <button
                        type="button"
                        @click="show = !show"
                        class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 transition-colors"
                        :aria-label="show ? 'إخفاء كلمة المرور' : 'إظهار كلمة المرور'"
                    >
                        <svg x-show="!show" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                        </svg>
                        <svg x-show="show" x-cloak class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                        </svg>
                    </button>
                </div>
            </div>

            {{-- تذكرني --}}
            <div class="flex items-center justify-between">
                <label class="flex items-center gap-2.5 cursor-pointer select-none">
                    <input
                        type="checkbox"
                        name="remember"
                        class="w-4 h-4 rounded border-gray-300 text-primary-600 focus:ring-primary-500"
                    >
                    <span class="text-sm text-gray-600">تذكرني لمدة 30 يوم</span>
                </label>
            </div>

            {{-- زر الدخول --}}
            <button
                type="submit"
                :disabled="loading"
                class="w-full py-3.5 bg-primary-600 hover:bg-primary-700 disabled:opacity-70 disabled:cursor-not-allowed
                       text-white font-bold text-sm rounded-xl transition-colors shadow-sm shadow-primary-200"
            >
                <span x-show="!loading">تسجيل الدخول</span>
                <span x-show="loading" x-cloak class="flex items-center justify-center gap-2">
                    <svg class="animate-spin w-4 h-4" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                    </svg>
                    جاري الدخول...
                </span>
            </button>

        </div>
    </form>

    {{-- فاصل --}}
    <div class="flex items-center gap-3 my-6">
        <div class="flex-1 h-px bg-gray-200"></div>
        <span class="text-xs text-gray-400 font-medium">أو</span>
        <div class="flex-1 h-px bg-gray-200"></div>
    </div>

    {{-- رابط التسجيل --}}
    <a href="{{ route('register') }}"
       class="flex items-center justify-center w-full py-3.5 border-2 border-gray-200 hover:border-primary-300 hover:bg-primary-50
              text-gray-700 hover:text-primary-700 font-semibold text-sm rounded-xl transition-all">
        إنشاء حساب جديد مجاناً
    </a>

@endsection
