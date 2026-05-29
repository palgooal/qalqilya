{{--
|--------------------------------------------------------------------------
| إعادة تعيين كلمة المرور — auth/reset-password.blade.php
|--------------------------------------------------------------------------
| المتحكم : PasswordResetController@showReset / @reset
| المسار  : GET|POST /reset-password/{token}
--}}

@extends('layouts.auth')

@section('title', 'تعيين كلمة مرور جديدة')

@section('hero-text')
    <p class="text-xl font-bold text-white">كلمة مرور جديدة</p>
    <p class="text-primary-200">اختر كلمة مرور قوية لحماية حسابك.</p>
@endsection

@section('form')

    <div class="mb-8">
        <h2 class="text-2xl font-extrabold text-gray-900">تعيين كلمة مرور جديدة</h2>
    </div>

    <form method="POST" action="{{ route('password.store') }}" x-data="{ loading: false }" @submit="loading = true">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">

        <div class="space-y-5">

            <div>
                <label for="email" class="block text-sm font-semibold text-gray-700 mb-1.5">البريد الإلكتروني</label>
                <input type="email" id="email" name="email" value="{{ old('email', $email ?? '') }}"
                       required autocomplete="email"
                       class="w-full px-4 py-3 border {{ $errors->has('email') ? 'border-red-400' : 'border-gray-200' }}
                              rounded-xl text-sm focus:outline-none focus:border-primary-500 focus:ring-2 focus:ring-primary-100 transition-all"
                       dir="ltr">
                @error('email') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>

            <div x-data="{ show: false }">
                <label for="password" class="block text-sm font-semibold text-gray-700 mb-1.5">كلمة المرور الجديدة</label>
                <div class="relative">
                    <input :type="show ? 'text' : 'password'" id="password" name="password"
                           required autocomplete="new-password" placeholder="8 أحرف على الأقل"
                           class="w-full px-4 py-3 border {{ $errors->has('password') ? 'border-red-400' : 'border-gray-200' }}
                                  rounded-xl text-sm focus:outline-none focus:border-primary-500 focus:ring-2 focus:ring-primary-100 transition-all pe-11"
                           dir="ltr">
                    <button type="button" @click="show = !show"
                            class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0zM2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                        </svg>
                    </button>
                </div>
                @error('password') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="password_confirmation" class="block text-sm font-semibold text-gray-700 mb-1.5">تأكيد كلمة المرور</label>
                <input type="password" id="password_confirmation" name="password_confirmation"
                       required autocomplete="new-password" placeholder="أعد الكتابة"
                       class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm
                              focus:outline-none focus:border-primary-500 focus:ring-2 focus:ring-primary-100 transition-all"
                       dir="ltr">
            </div>

            <button type="submit" :disabled="loading"
                    class="w-full py-3.5 bg-primary-600 hover:bg-primary-700 disabled:opacity-70
                           text-white font-bold text-sm rounded-xl transition-colors">
                <span x-show="!loading">حفظ كلمة المرور الجديدة</span>
                <span x-show="loading" x-cloak class="flex items-center justify-center gap-2">
                    <svg class="animate-spin w-4 h-4" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                    </svg>
                    جاري الحفظ...
                </span>
            </button>

        </div>
    </form>

@endsection
