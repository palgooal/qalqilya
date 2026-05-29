{{--
|--------------------------------------------------------------------------
| تسجيل منشأة جديدة — public/businesses/create.blade.php
|--------------------------------------------------------------------------
| المتحكم: Public\BusinessController@create / @store
--}}

@extends('layouts.app')

@section('title', 'سجّل منشأتك')
@section('description', 'أضف منشأتك إلى دليل اسأل قلقيلية ليصل إليها العملاء بسهولة.')

@section('content')
    <section class="bg-gray-50 py-10 sm:py-14">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="mb-8">
                <a href="{{ route('businesses.index') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-primary-700 hover:text-primary-800">
                    <span aria-hidden="true">→</span>
                    <span>العودة إلى المتاجر</span>
                </a>

                <div class="mt-5 max-w-3xl">
                    <h1 class="text-3xl sm:text-4xl font-extrabold text-gray-900">سجّل منشأتك</h1>
                    <p class="mt-3 text-base text-gray-600 leading-8">
                        أرسل بيانات منشأتك الأساسية، وسيتم مراجعتها قبل ظهورها في الدليل.
                    </p>
                </div>
            </div>

            @guest
                <div class="mb-6 rounded-2xl border border-amber-200 bg-amber-50 px-5 py-4 text-amber-900">
                    <p class="text-sm font-semibold">تحتاج إلى تسجيل الدخول قبل حفظ بيانات المنشأة.</p>
                    <div class="mt-3 flex flex-wrap gap-3">
                        <a href="{{ route('login') }}" class="inline-flex items-center justify-center px-4 py-2 rounded-xl bg-primary-600 text-white text-sm font-bold hover:bg-primary-700 transition-colors">
                            تسجيل الدخول
                        </a>
                        <a href="{{ route('register') }}" class="inline-flex items-center justify-center px-4 py-2 rounded-xl bg-white border border-amber-200 text-amber-900 text-sm font-bold hover:bg-amber-100 transition-colors">
                            إنشاء حساب جديد
                        </a>
                    </div>
                </div>
            @endguest

            <form method="POST" action="{{ route('businesses.store') }}" enctype="multipart/form-data" class="bg-white border border-gray-100 rounded-2xl shadow-sm overflow-hidden">
                @csrf

                <div class="p-5 sm:p-8 space-y-8">
                    <div>
                        <h2 class="text-lg font-bold text-gray-900">المعلومات الأساسية</h2>
                        <div class="mt-5 grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div>
                                <label for="name_ar" class="block text-sm font-semibold text-gray-700 mb-1.5">
                                    اسم المنشأة بالعربية <span class="text-red-500">*</span>
                                </label>
                                <input type="text" id="name_ar" name="name_ar" value="{{ old('name_ar') }}" required maxlength="150"
                                       class="w-full px-4 py-3 border {{ $errors->has('name_ar') ? 'border-red-400 bg-red-50' : 'border-gray-200' }} rounded-xl text-sm focus:outline-none focus:border-primary-500 focus:ring-2 focus:ring-primary-100 transition-all">
                                @error('name_ar') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label for="name_en" class="block text-sm font-semibold text-gray-700 mb-1.5">
                                    اسم المنشأة بالإنجليزية <span class="text-gray-400 font-normal">(اختياري)</span>
                                </label>
                                <input type="text" id="name_en" name="name_en" value="{{ old('name_en') }}" maxlength="150" dir="ltr"
                                       class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-primary-500 focus:ring-2 focus:ring-primary-100 transition-all">
                                @error('name_en') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label for="category_id" class="block text-sm font-semibold text-gray-700 mb-1.5">
                                    التصنيف <span class="text-red-500">*</span>
                                </label>
                                <select id="category_id" name="category_id" required
                                        class="w-full px-4 py-3 border {{ $errors->has('category_id') ? 'border-red-400 bg-red-50' : 'border-gray-200' }} rounded-xl text-sm bg-white focus:outline-none focus:border-primary-500 transition-all">
                                    <option value="">اختر التصنيف</option>
                                    @foreach($categories ?? collect() as $category)
                                        <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>
                                            {{ trim(($category->icon ? $category->icon . ' ' : '') . $category->name_ar) }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('category_id') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                                @if(($categories ?? collect())->isEmpty())
                                    <p class="mt-1 text-xs text-amber-700">لا توجد تصنيفات متاحة حاليا. أضف التصنيفات من لوحة الإدارة أولا.</p>
                                @endif
                            </div>

                            <div>
                                <label for="area" class="block text-sm font-semibold text-gray-700 mb-1.5">المنطقة / الحي</label>
                                <select id="area" name="area"
                                        class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm bg-white focus:outline-none focus:border-primary-500 transition-all">
                                    <option value="">اختر المنطقة</option>
                                    @foreach($areas ?? [] as $area)
                                        <option value="{{ $area }}" @selected(old('area') === $area)>{{ $area }}</option>
                                    @endforeach
                                </select>
                                @error('area') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                            </div>

                            <div class="md:col-span-2">
                                <label for="description" class="block text-sm font-semibold text-gray-700 mb-1.5">وصف مختصر</label>
                                <textarea id="description" name="description" rows="4" maxlength="2000"
                                          class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-primary-500 focus:ring-2 focus:ring-primary-100 resize-none transition-all"
                                          placeholder="اكتب نبذة عن المنشأة، الخدمات، وساعات التوفر العامة...">{{ old('description') }}</textarea>
                                @error('description') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                            </div>
                        </div>
                    </div>

                    <div class="border-t border-gray-100 pt-8">
                        <h2 class="text-lg font-bold text-gray-900">التواصل والموقع</h2>
                        <div class="mt-5 grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div>
                                <label for="phone" class="block text-sm font-semibold text-gray-700 mb-1.5">رقم الهاتف</label>
                                <input type="tel" id="phone" name="phone" value="{{ old('phone') }}" maxlength="20" dir="ltr" placeholder="059xxxxxxx"
                                       class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-primary-500 focus:ring-2 focus:ring-primary-100 transition-all">
                                @error('phone') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label for="whatsapp" class="block text-sm font-semibold text-gray-700 mb-1.5">رقم واتساب</label>
                                <input type="tel" id="whatsapp" name="whatsapp" value="{{ old('whatsapp') }}" maxlength="20" dir="ltr" placeholder="059xxxxxxx"
                                       class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-primary-500 focus:ring-2 focus:ring-primary-100 transition-all">
                                @error('whatsapp') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label for="email" class="block text-sm font-semibold text-gray-700 mb-1.5">البريد الإلكتروني</label>
                                <input type="email" id="email" name="email" value="{{ old('email') }}" maxlength="150" dir="ltr"
                                       class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-primary-500 focus:ring-2 focus:ring-primary-100 transition-all">
                                @error('email') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label for="website" class="block text-sm font-semibold text-gray-700 mb-1.5">الموقع الإلكتروني</label>
                                <input type="url" id="website" name="website" value="{{ old('website') }}" maxlength="255" dir="ltr" placeholder="https://example.com"
                                       class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-primary-500 focus:ring-2 focus:ring-primary-100 transition-all">
                                @error('website') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                            </div>

                            <div class="md:col-span-2">
                                <label for="address" class="block text-sm font-semibold text-gray-700 mb-1.5">العنوان التفصيلي</label>
                                <input type="text" id="address" name="address" value="{{ old('address') }}" maxlength="255"
                                       class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-primary-500 focus:ring-2 focus:ring-primary-100 transition-all"
                                       placeholder="مثال: شارع الرئيسي، قرب البلدية">
                                @error('address') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                            </div>
                        </div>
                    </div>

                    <div class="border-t border-gray-100 pt-8">
                        <h2 class="text-lg font-bold text-gray-900">صور وروابط</h2>
                        <div class="mt-5 grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div>
                                <label for="logo" class="block text-sm font-semibold text-gray-700 mb-1.5">الشعار</label>
                                <input type="file" id="logo" name="logo" accept="image/*"
                                       class="block w-full text-sm text-gray-500 file:mr-0 file:ml-3 file:py-2.5 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-primary-50 file:text-primary-700 hover:file:bg-primary-100">
                                @error('logo') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label for="cover_image" class="block text-sm font-semibold text-gray-700 mb-1.5">صورة الغلاف</label>
                                <input type="file" id="cover_image" name="cover_image" accept="image/*"
                                       class="block w-full text-sm text-gray-500 file:mr-0 file:ml-3 file:py-2.5 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-primary-50 file:text-primary-700 hover:file:bg-primary-100">
                                @error('cover_image') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label for="facebook_url" class="block text-sm font-semibold text-gray-700 mb-1.5">رابط فيسبوك</label>
                                <input type="url" id="facebook_url" name="facebook_url" value="{{ old('facebook_url') }}" maxlength="255" dir="ltr"
                                       class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-primary-500 focus:ring-2 focus:ring-primary-100 transition-all">
                                @error('facebook_url') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label for="instagram_url" class="block text-sm font-semibold text-gray-700 mb-1.5">رابط إنستغرام</label>
                                <input type="url" id="instagram_url" name="instagram_url" value="{{ old('instagram_url') }}" maxlength="255" dir="ltr"
                                       class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-primary-500 focus:ring-2 focus:ring-primary-100 transition-all">
                                @error('instagram_url') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <div class="px-5 sm:px-8 py-5 bg-gray-50 border-t border-gray-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                    <p class="text-xs text-gray-500">سيظهر المتجر في الدليل بعد مراجعة الإدارة واعتماده.</p>
                    <button type="submit"
                            class="inline-flex items-center justify-center px-6 py-3 rounded-xl bg-primary-600 text-white text-sm font-bold hover:bg-primary-700 disabled:opacity-60 transition-colors"
                            @guest disabled title="سجّل الدخول أولا" @endguest>
                        إرسال للمراجعة
                    </button>
                </div>
            </form>
        </div>
    </section>
@endsection
