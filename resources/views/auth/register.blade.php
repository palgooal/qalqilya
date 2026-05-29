{{--
|--------------------------------------------------------------------------
| صفحة التسجيل — auth/register.blade.php
|--------------------------------------------------------------------------
| المتحكم : AuthController@showRegister / @register
| المسار  : GET|POST /register
--}}

@extends('layouts.auth')

@section('title', 'إنشاء حساب جديد')

@section('hero-text')
    <p class="text-xl font-bold text-white">انضم لمجتمع قلقيلية الرقمي</p>
    <p class="text-primary-200 leading-relaxed">
        سجّل مجاناً وابدأ بتصفح المتاجر، كتابة التقييمات، والتقديم على الوظائف المحلية.
    </p>
@endsection

@section('form')

    {{-- العنوان --}}
    <div class="mb-8">
        <h2 class="text-2xl font-extrabold text-gray-900">إنشاء حساب جديد</h2>
        <p class="text-sm text-gray-500 mt-1">
            لديك حساب بالفعل؟
            <a href="{{ route('login') }}" class="text-primary-600 font-semibold hover:text-primary-700 transition-colors">
                سجّل دخولك
            </a>
        </p>
    </div>

    {{-- أخطاء عامة --}}
    @if($errors->any())
        <div class="mb-5 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-sm">
            <p class="font-semibold mb-1">يرجى تصحيح الأخطاء التالية:</p>
            <ul class="list-disc list-inside space-y-0.5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- النموذج --}}
    <form method="POST" action="{{ route('register') }}" x-data="{ loading: false, accountType: 'user' }" @submit="loading = true">
        @csrf

        <div class="space-y-5">

            {{-- نوع الحساب --}}
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">نوع الحساب</label>
                <div class="grid grid-cols-2 gap-3">
                    <label
                        class="relative flex items-center gap-3 p-3.5 border-2 rounded-xl cursor-pointer transition-all"
                        :class="accountType === 'user' ? 'border-primary-500 bg-primary-50' : 'border-gray-200 hover:border-gray-300'"
                    >
                        <input type="radio" name="account_type" value="user"
                               x-model="accountType" class="sr-only">
                        <span class="text-2xl" aria-hidden="true">👤</span>
                        <div>
                            <p class="text-sm font-semibold text-gray-800">مستخدم</p>
                            <p class="text-xs text-gray-500">تصفح وتقييم</p>
                        </div>
                        <div x-show="accountType === 'user'"
                             class="absolute top-2 left-2 w-4 h-4 bg-primary-600 rounded-full flex items-center justify-center">
                            <svg class="w-2.5 h-2.5 text-white" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                            </svg>
                        </div>
                    </label>

                    <label
                        class="relative flex items-center gap-3 p-3.5 border-2 rounded-xl cursor-pointer transition-all"
                        :class="accountType === 'owner' ? 'border-primary-500 bg-primary-50' : 'border-gray-200 hover:border-gray-300'"
                    >
                        <input type="radio" name="account_type" value="owner"
                               x-model="accountType" class="sr-only">
                        <span class="text-2xl" aria-hidden="true">🏪</span>
                        <div>
                            <p class="text-sm font-semibold text-gray-800">صاحب منشأة</p>
                            <p class="text-xs text-gray-500">سجّل نشاطك</p>
                        </div>
                        <div x-show="accountType === 'owner'" x-cloak
                             class="absolute top-2 left-2 w-4 h-4 bg-primary-600 rounded-full flex items-center justify-center">
                            <svg class="w-2.5 h-2.5 text-white" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                            </svg>
                        </div>
                    </label>
                </div>
            </div>

            {{-- الاسم الكامل --}}
            <div>
                <label for="name" class="block text-sm font-semibold text-gray-700 mb-1.5">
                    الاسم الكامل
                </label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name') }}"
                    required
                    autocomplete="name"
                    autofocus
                    placeholder="محمد أحمد"
                    class="w-full px-4 py-3 border {{ $errors->has('name') ? 'border-red-400 bg-red-50' : 'border-gray-200' }}
                           rounded-xl text-sm text-gray-800 placeholder-gray-400
                           focus:outline-none focus:border-primary-500 focus:ring-2 focus:ring-primary-100 transition-all"
                >
                @error('name')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- رقم الهاتف --}}
            <div>
                <label for="phone" class="block text-sm font-semibold text-gray-700 mb-1.5">
                    رقم الهاتف
                    <span class="text-gray-400 font-normal">(اختياري)</span>
                </label>
                <input
                    type="tel"
                    id="phone"
                    name="phone"
                    value="{{ old('phone') }}"
                    autocomplete="tel"
                    placeholder="0599000000"
                    class="w-full px-4 py-3 border {{ $errors->has('phone') ? 'border-red-400 bg-red-50' : 'border-gray-200' }}
                           rounded-xl text-sm text-gray-800 placeholder-gray-400
                           focus:outline-none focus:border-primary-500 focus:ring-2 focus:ring-primary-100 transition-all"
                    dir="ltr"
                >
                @error('phone')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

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

            {{-- كلمة المرور --}}
            <div x-data="{ show: false }">
                <label for="password" class="block text-sm font-semibold text-gray-700 mb-1.5">
                    كلمة المرور
                </label>
                <div class="relative">
                    <input
                        :type="show ? 'text' : 'password'"
                        id="password"
                        name="password"
                        required
                        autocomplete="new-password"
                        placeholder="8 أحرف على الأقل"
                        class="w-full px-4 py-3 border {{ $errors->has('password') ? 'border-red-400 bg-red-50' : 'border-gray-200' }}
                               rounded-xl text-sm text-gray-800 placeholder-gray-400
                               focus:outline-none focus:border-primary-500 focus:ring-2 focus:ring-primary-100 transition-all pe-11"
                        dir="ltr"
                    >
                    <button type="button" @click="show = !show"
                            class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 transition-colors"
                            :aria-label="show ? 'إخفاء' : 'إظهار'">
                        <svg x-show="!show" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0zM2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                        </svg>
                        <svg x-show="show" x-cloak class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                        </svg>
                    </button>
                </div>
                @error('password')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- تأكيد كلمة المرور --}}
            <div>
                <label for="password_confirmation" class="block text-sm font-semibold text-gray-700 mb-1.5">
                    تأكيد كلمة المرور
                </label>
                <input
                    type="password"
                    id="password_confirmation"
                    name="password_confirmation"
                    required
                    autocomplete="new-password"
                    placeholder="أعد كتابة كلمة المرور"
                    class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm text-gray-800 placeholder-gray-400
                           focus:outline-none focus:border-primary-500 focus:ring-2 focus:ring-primary-100 transition-all"
                    dir="ltr"
                >
            </div>

            {{-- الموافقة على الشروط --}}
            <div>
                <label class="flex items-start gap-3 cursor-pointer">
                    <input
                        type="checkbox"
                        name="terms"
                        required
                        class="w-4 h-4 rounded border-gray-300 text-primary-600 focus:ring-primary-500 mt-0.5 shrink-0"
                    >
                    <span class="text-sm text-gray-600 leading-relaxed">
                        أوافق على
                        <a href="#" class="text-primary-600 hover:underline font-medium">شروط الاستخدام</a>
                        و
                        <a href="#" class="text-primary-600 hover:underline font-medium">سياسة الخصوصية</a>
                    </span>
                </label>
                @error('terms')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- زر التسجيل --}}
            <button
                type="submit"
                :disabled="loading"
                class="w-full py-3.5 bg-accent-600 hover:bg-accent-700 disabled:opacity-70 disabled:cursor-not-allowed
                       text-white font-bold text-sm rounded-xl transition-colors shadow-sm"
            >
                <span x-show="!loading">إنشاء الحساب</span>
                <span x-show="loading" x-cloak class="flex items-center justify-center gap-2">
                    <svg class="animate-spin w-4 h-4" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                    </svg>
                    جاري إنشاء الحساب...
                </span>
            </button>

        </div>
    </form>

@endsection
