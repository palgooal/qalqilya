{{--
|--------------------------------------------------------------------------
| الملف الشخصي للمستخدم — profile/edit.blade.php
|--------------------------------------------------------------------------
| المسار: GET /profile
--}}

@extends('layouts.app')

@section('title', 'ملفي الشخصي')

@section('content')
    @php
        $user = auth()->user();
    @endphp

    <section class="bg-gray-50 py-10 sm:py-14">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white border border-gray-100 rounded-2xl shadow-sm overflow-hidden">
                <div class="px-5 sm:px-8 py-7 border-b border-gray-100">
                    <div class="flex flex-col sm:flex-row sm:items-center gap-5">
                        <div class="w-16 h-16 rounded-2xl bg-primary-100 flex items-center justify-center shrink-0">
                            <span class="text-2xl font-extrabold text-primary-700">
                                {{ mb_substr($user->name, 0, 1) }}
                            </span>
                        </div>

                        <div class="min-w-0">
                            <h1 class="text-2xl font-extrabold text-gray-900 truncate">
                                {{ $user->name }}
                            </h1>
                            <p class="mt-1 text-sm text-gray-500 truncate" dir="ltr">
                                {{ $user->email }}
                            </p>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-0">
                    <div class="md:col-span-2 px-5 sm:px-8 py-7">
                        <h2 class="text-lg font-bold text-gray-900 mb-5">بيانات الحساب</h2>

                        <dl class="divide-y divide-gray-100">
                            <div class="py-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-1">
                                <dt class="text-sm font-semibold text-gray-600">الاسم</dt>
                                <dd class="text-sm text-gray-900">{{ $user->name }}</dd>
                            </div>

                            <div class="py-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-1">
                                <dt class="text-sm font-semibold text-gray-600">البريد الإلكتروني</dt>
                                <dd class="text-sm text-gray-900" dir="ltr">{{ $user->email }}</dd>
                            </div>

                            <div class="py-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-1">
                                <dt class="text-sm font-semibold text-gray-600">رقم الهاتف</dt>
                                <dd class="text-sm text-gray-900" dir="ltr">{{ $user->phone ?: 'غير مضاف' }}</dd>
                            </div>

                            <div class="py-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-1">
                                <dt class="text-sm font-semibold text-gray-600">حالة الحساب</dt>
                                <dd>
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold {{ $user->status === 'active' ? 'bg-green-50 text-green-700' : 'bg-amber-50 text-amber-700' }}">
                                        {{ $user->status === 'active' ? 'نشط' : $user->status }}
                                    </span>
                                </dd>
                            </div>

                            <div class="py-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-1">
                                <dt class="text-sm font-semibold text-gray-600">تاريخ التسجيل</dt>
                                <dd class="text-sm text-gray-900">
                                    {{ optional($user->created_at)->format('Y-m-d') ?: 'غير متاح' }}
                                </dd>
                            </div>
                        </dl>
                    </div>

                    <aside class="bg-gray-50 border-t md:border-t-0 md:border-r border-gray-100 px-5 sm:px-8 py-7">
                        <h2 class="text-lg font-bold text-gray-900 mb-5">روابط سريعة</h2>

                        <div class="space-y-3">
                            @if($user->hasRole(['business_owner', 'staff']))
                                <a href="{{ route('owner.dashboard') }}"
                                   class="flex items-center justify-between gap-3 w-full px-4 py-3 rounded-xl bg-white border border-gray-200 text-sm font-semibold text-gray-700 hover:border-primary-300 hover:text-primary-700 transition-colors">
                                    <span>لوحة المتجر</span>
                                    <span aria-hidden="true">←</span>
                                </a>

                                <a href="{{ route('owner.profile.edit') }}"
                                   class="flex items-center justify-between gap-3 w-full px-4 py-3 rounded-xl bg-white border border-gray-200 text-sm font-semibold text-gray-700 hover:border-primary-300 hover:text-primary-700 transition-colors">
                                    <span>بيانات المتجر</span>
                                    <span aria-hidden="true">←</span>
                                </a>
                            @endif

                            @if($user->hasRole(['super_admin', 'city_admin']))
                                <a href="{{ route('admin.dashboard') }}"
                                   class="flex items-center justify-between gap-3 w-full px-4 py-3 rounded-xl bg-white border border-gray-200 text-sm font-semibold text-gray-700 hover:border-primary-300 hover:text-primary-700 transition-colors">
                                    <span>لوحة الإدارة</span>
                                    <span aria-hidden="true">←</span>
                                </a>
                            @endif

                            <a href="{{ route('businesses.index') }}"
                               class="flex items-center justify-between gap-3 w-full px-4 py-3 rounded-xl bg-white border border-gray-200 text-sm font-semibold text-gray-700 hover:border-primary-300 hover:text-primary-700 transition-colors">
                                <span>تصفح المتاجر</span>
                                <span aria-hidden="true">←</span>
                            </a>

                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit"
                                        class="w-full px-4 py-3 rounded-xl bg-red-50 text-sm font-bold text-red-700 hover:bg-red-100 transition-colors">
                                    تسجيل الخروج
                                </button>
                            </form>
                        </div>
                    </aside>
                </div>
            </div>
        </div>
    </section>
@endsection
