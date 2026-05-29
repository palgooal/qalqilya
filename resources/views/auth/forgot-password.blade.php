{{--
|--------------------------------------------------------------------------
| نسيت كلمة المرور — auth/forgot-password.blade.php
|--------------------------------------------------------------------------
| المتحكم : PasswordResetController@showForgot / @sendResetLink
| المسار  : GET|POST /forgot-password
--}}

@extends('layouts.auth')

@section('title', 'استعادة كلمة المرور')

@section('hero-text')
    <p class="text-xl font-bold text-white">استعادة الوصول</p>
    <p class="text-primary-200 leading-relaxed">
        أدخل بريدك الإلكتروني وسنرسل لك رابطاً لإعادة تعيين كلمة المرور.
    </p>
@endsection

@section('form')

    <div class="mb-8">
        <h2 class="text-2xl font-extrabold text-gray-900">نسيت كلمة المرور؟</h2>
        <p class="text-sm text-gray-500 mt-1">سنرسل رابط الاستعادة على بريدك الإلكتروني</p>
    </div>

    {{-- رسالة النجاح --}}
    @if(session('status'))
        <div class="mb-6 flex items-start gap-3 bg-green-50 border border-green-200 text-green-700 px-4 py-4 rounded-xl text-sm">
            <svg class="w-5 h-5 shrink-0 mt-0.5 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
            </svg>
            <div>
                <p class="font-semibold">تم إرسال الرابط!</p>
                <p class="mt-0.5 text-green-600">{{ session('status') }}</p>
            </div>
        </div>
    @endif

    <form method="POST" action="{{ route('password.email') }}" x-data="{ loading: false }" @submit="loading = true">
        @csrf

        <div class="space-y-5">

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
                    autofocus
                    placeholder="example@email.com"
                    class="w-full px-4 py-3 border {{ $errors->has('email') ? 'border-red-400 bg-red-50' : 'border-gray-200' }}
                           rounded-xl text-sm text-gray-800 placeholder-gray-400
                           focus:outline-none focus:border-primary-500 focus:ring-2 focus:ring-primary-100 transition-all"
                    dir="ltr"
                >
                @error('email')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <button
                type="submit"
                :disabled="loading"
                class="w-full py-3.5 bg-primary-600 hover:bg-primary-700 disabled:opacity-70
                       text-white font-bold text-sm rounded-xl transition-colors"
            >
                <span x-show="!loading">إرسال رابط الاستعادة</span>
                <span x-show="loading" x-cloak class="flex items-center justify-center gap-2">
                    <svg class="animate-spin w-4 h-4" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                    </svg>
                    جاري الإرسال...
                </span>
            </button>

            <div class="text-center">
                <a href="{{ route('login') }}" class="text-sm text-primary-600 hover:text-primary-700 font-semibold transition-colors flex items-center justify-center gap-1">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                    العودة لتسجيل الدخول
                </a>
            </div>

        </div>
    </form>

@endsection
