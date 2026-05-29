{{--
|--------------------------------------------------------------------------
| تعديل بيانات المتجر — owner/profile/edit.blade.php
|--------------------------------------------------------------------------
| المتحكم : Owner\ProfileController@edit / @update / @updateHours
| Tabs: معلومات أساسية | الاتصال والموقع | ساعات العمل | SEO
--}}

@extends('layouts.owner', ['business' => $business])

@section('title', 'تعديل بيانات المتجر')
@section('page-title', 'تعديل بيانات المتجر')

@section('content')

<div x-data="{ activeTab: 'basic' }" class="space-y-6">

    {{-- ─── Tabs ─── --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="flex border-b border-gray-100 overflow-x-auto">
            @foreach([
                ['id' => 'basic',    'label' => 'معلومات أساسية'],
                ['id' => 'contact',  'label' => 'الاتصال والموقع'],
                ['id' => 'hours',    'label' => 'ساعات العمل'],
                ['id' => 'seo',      'label' => 'SEO'],
            ] as $tab)
                <button
                    @click="activeTab = '{{ $tab['id'] }}'"
                    :class="activeTab === '{{ $tab['id'] }}' ? 'border-b-2 border-primary-600 text-primary-600 font-semibold' : 'text-gray-500 hover:text-gray-700'"
                    class="px-5 py-4 text-sm font-medium whitespace-nowrap transition-colors"
                >
                    {{ $tab['label'] }}
                </button>
            @endforeach
        </div>

        {{-- ─── Tab: المعلومات الأساسية ─── --}}
        <div x-show="activeTab === 'basic'" class="p-6">
            <form method="POST" action="{{ route('owner.profile.update') }}" enctype="multipart/form-data">
                @csrf @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                    {{-- صورة الغلاف --}}
                    <div class="md:col-span-2">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">صورة الغلاف</label>
                        <div class="flex items-start gap-4">
                            @if($business->cover_image)
                                <img src="{{ Storage::url($business->cover_image) }}"
                                     alt="صورة الغلاف الحالية"
                                     class="w-24 h-16 object-cover rounded-xl border border-gray-200">
                            @endif
                            <div class="flex-1">
                                <input type="file" name="cover_image" accept="image/*"
                                       class="block w-full text-sm text-gray-500 file:mr-0 file:ml-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-primary-50 file:text-primary-700 hover:file:bg-primary-100">
                                <p class="text-xs text-gray-400 mt-1">JPG, PNG, WebP — الحد الأقصى 2MB</p>
                            </div>
                        </div>
                        @error('cover_image') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                    {{-- الاسم بالعربية --}}
                    <div>
                        <label for="name_ar" class="block text-sm font-semibold text-gray-700 mb-1.5">
                            اسم المتجر بالعربية <span class="text-red-500">*</span>
                        </label>
                        <input type="text" id="name_ar" name="name_ar"
                               value="{{ old('name_ar', $business->name_ar) }}" required
                               class="w-full px-4 py-2.5 border {{ $errors->has('name_ar') ? 'border-red-400' : 'border-gray-200' }} rounded-xl text-sm focus:outline-none focus:border-primary-500 focus:ring-2 focus:ring-primary-100 transition-all">
                        @error('name_ar') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                    {{-- الاسم بالإنجليزية --}}
                    <div>
                        <label for="name_en" class="block text-sm font-semibold text-gray-700 mb-1.5">
                            اسم المتجر بالإنجليزية <span class="text-gray-400 font-normal">(اختياري)</span>
                        </label>
                        <input type="text" id="name_en" name="name_en" dir="ltr"
                               value="{{ old('name_en', $business->name_en) }}"
                               class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-primary-500 focus:ring-2 focus:ring-primary-100 transition-all">
                    </div>

                    {{-- التصنيف --}}
                    <div x-data="{ selectedCat: '{{ old('category_id', $business->category_id) }}' }">
                        <label for="category_id" class="block text-sm font-semibold text-gray-700 mb-1.5">
                            التصنيف <span class="text-red-500">*</span>
                        </label>
                        <select id="category_id" name="category_id" required x-model="selectedCat"
                                class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-primary-500 bg-white transition-all">
                            <option value="">-- اختر التصنيف --</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ old('category_id', $business->category_id) == $category->id ? 'selected' : '' }}>
                                    {{ $category->icon }} {{ $category->name_ar }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                    {{-- الوصف --}}
                    <div class="md:col-span-2">
                        <label for="description" class="block text-sm font-semibold text-gray-700 mb-1.5">
                            وصف المتجر
                        </label>
                        <textarea id="description" name="description" rows="4" maxlength="2000"
                                  placeholder="اكتب وصفاً مختصراً عن منشأتك، خدماتك، ومميزاتك..."
                                  class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-primary-500 focus:ring-2 focus:ring-primary-100 resize-none transition-all"
                        >{{ old('description', $business->description) }}</textarea>
                        <p class="text-xs text-gray-400 mt-1">الحد الأقصى 2000 حرف</p>
                    </div>

                </div>

                <div class="mt-6 flex justify-end">
                    <button type="submit" class="px-6 py-2.5 bg-primary-600 hover:bg-primary-700 text-white text-sm font-semibold rounded-xl transition-colors">
                        حفظ المعلومات الأساسية
                    </button>
                </div>
            </form>
        </div>

        {{-- ─── Tab: الاتصال والموقع ─── --}}
        <div x-show="activeTab === 'contact'" x-cloak class="p-6">
            <form method="POST" action="{{ route('owner.profile.update') }}" enctype="multipart/form-data">
                @csrf @method('PUT')
                {{-- إعادة إرسال الحقول الأساسية --}}
                <input type="hidden" name="name_ar" value="{{ $business->name_ar }}">
                <input type="hidden" name="category_id" value="{{ $business->category_id }}">

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                    <div>
                        <label for="phone" class="block text-sm font-semibold text-gray-700 mb-1.5">رقم الهاتف</label>
                        <input type="tel" id="phone" name="phone" dir="ltr"
                               value="{{ old('phone', $business->phone) }}" placeholder="059xxxxxxx"
                               class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-primary-500 focus:ring-2 focus:ring-primary-100 transition-all">
                    </div>

                    <div>
                        <label for="whatsapp" class="block text-sm font-semibold text-gray-700 mb-1.5">رقم واتساب</label>
                        <input type="tel" id="whatsapp" name="whatsapp" dir="ltr"
                               value="{{ old('whatsapp', $business->whatsapp) }}" placeholder="059xxxxxxx"
                               class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-primary-500 focus:ring-2 focus:ring-primary-100 transition-all">
                    </div>

                    <div>
                        <label for="email" class="block text-sm font-semibold text-gray-700 mb-1.5">البريد الإلكتروني</label>
                        <input type="email" id="email" name="email" dir="ltr"
                               value="{{ old('email', $business->email) }}"
                               class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-primary-500 focus:ring-2 focus:ring-primary-100 transition-all">
                    </div>

                    <div>
                        <label for="website" class="block text-sm font-semibold text-gray-700 mb-1.5">الموقع الإلكتروني</label>
                        <input type="url" id="website" name="website" dir="ltr"
                               value="{{ old('website', $business->website) }}" placeholder="https://..."
                               class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-primary-500 focus:ring-2 focus:ring-primary-100 transition-all">
                        @error('website') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div class="md:col-span-2">
                        <label for="address" class="block text-sm font-semibold text-gray-700 mb-1.5">العنوان التفصيلي</label>
                        <input type="text" id="address" name="address"
                               value="{{ old('address', $business->address) }}" placeholder="مثال: شارع الأحرار، بجانب مسجد النور"
                               class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-primary-500 focus:ring-2 focus:ring-primary-100 transition-all">
                    </div>

                    <div>
                        <label for="area" class="block text-sm font-semibold text-gray-700 mb-1.5">المنطقة / الحي</label>
                        <select id="area" name="area"
                                class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm bg-white focus:outline-none focus:border-primary-500 transition-all">
                            <option value="">-- اختر المنطقة --</option>
                            @foreach($areas as $area)
                                <option value="{{ $area }}" {{ old('area', $business->area) === $area ? 'selected' : '' }}>
                                    {{ $area }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">الإحداثيات (اختياري)</label>
                        <div class="flex gap-2">
                            <input type="number" name="latitude" step="any"
                                   value="{{ old('latitude', $business->latitude) }}" placeholder="خط العرض"
                                   class="flex-1 px-3 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-primary-500 transition-all" dir="ltr">
                            <input type="number" name="longitude" step="any"
                                   value="{{ old('longitude', $business->longitude) }}" placeholder="خط الطول"
                                   class="flex-1 px-3 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-primary-500 transition-all" dir="ltr">
                        </div>
                    </div>

                    <div>
                        <label for="facebook_url" class="block text-sm font-semibold text-gray-700 mb-1.5">رابط فيسبوك</label>
                        <input type="url" id="facebook_url" name="facebook_url" dir="ltr"
                               value="{{ old('facebook_url', $business->facebook_url) }}" placeholder="https://facebook.com/..."
                               class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-primary-500 transition-all">
                    </div>

                    <div>
                        <label for="instagram_url" class="block text-sm font-semibold text-gray-700 mb-1.5">رابط إنستغرام</label>
                        <input type="url" id="instagram_url" name="instagram_url" dir="ltr"
                               value="{{ old('instagram_url', $business->instagram_url) }}" placeholder="https://instagram.com/..."
                               class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-primary-500 transition-all">
                    </div>

                </div>

                <div class="mt-6 flex justify-end">
                    <button type="submit" class="px-6 py-2.5 bg-primary-600 hover:bg-primary-700 text-white text-sm font-semibold rounded-xl transition-colors">
                        حفظ معلومات الاتصال
                    </button>
                </div>
            </form>
        </div>

        {{-- ─── Tab: ساعات العمل ─── --}}
        <div x-show="activeTab === 'hours'" x-cloak class="p-6">
            @php
                $dayNames = ['الأحد', 'الاثنين', 'الثلاثاء', 'الأربعاء', 'الخميس', 'الجمعة', 'السبت'];
                $hoursMap = $business->hours->keyBy('day_of_week');
            @endphp

            <form method="POST" action="{{ route('owner.profile.hours') }}">
                @csrf @method('PUT')

                <div class="space-y-3">
                    @foreach($dayNames as $dayIndex => $dayName)
                        @php $hour = $hoursMap->get($dayIndex); @endphp

                        <div
                            x-data="{ open: {{ $hour?->is_open ? 'true' : 'false' }} }"
                            class="flex flex-col sm:flex-row sm:items-center gap-3 p-4 bg-gray-50 rounded-xl"
                        >
                            {{-- اسم اليوم + Toggle --}}
                            <div class="flex items-center gap-3 w-32 shrink-0">
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="checkbox" name="hours[{{ $dayIndex }}][is_open]"
                                           value="1" x-model="open"
                                           {{ $hour?->is_open ? 'checked' : '' }}
                                           class="sr-only peer">
                                    <div class="w-9 h-5 bg-gray-200 peer-checked:bg-primary-600 rounded-full peer-focus:ring-2 peer-focus:ring-primary-300 transition-all after:content-[''] after:absolute after:top-0.5 after:right-0.5 after:bg-white after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:after:translate-x-[-16px]"></div>
                                </label>
                                <span class="text-sm font-semibold text-gray-700 min-w-0">{{ $dayName }}</span>
                            </div>

                            {{-- أوقات العمل --}}
                            <div x-show="open" class="flex flex-wrap items-center gap-3 flex-1">
                                <div class="flex items-center gap-2">
                                    <span class="text-xs text-gray-500 shrink-0">من</span>
                                    <input type="time" name="hours[{{ $dayIndex }}][open_time]"
                                           value="{{ $hour?->open_time ? \Carbon\Carbon::parse($hour->open_time)->format('H:i') : '09:00' }}"
                                           class="px-3 py-1.5 border border-gray-200 rounded-lg text-sm focus:outline-none focus:border-primary-500 transition-all" dir="ltr">
                                </div>
                                <div class="flex items-center gap-2">
                                    <span class="text-xs text-gray-500 shrink-0">إلى</span>
                                    <input type="time" name="hours[{{ $dayIndex }}][close_time]"
                                           value="{{ $hour?->close_time ? \Carbon\Carbon::parse($hour->close_time)->format('H:i') : '22:00' }}"
                                           class="px-3 py-1.5 border border-gray-200 rounded-lg text-sm focus:outline-none focus:border-primary-500 transition-all" dir="ltr">
                                </div>
                                <div>
                                    <input type="text" name="hours[{{ $dayIndex }}][notes]"
                                           value="{{ $hour?->notes }}"
                                           placeholder="ملاحظة (اختياري)"
                                           class="px-3 py-1.5 border border-gray-200 rounded-lg text-sm w-40 focus:outline-none focus:border-primary-500 transition-all">
                                </div>
                            </div>

                            <div x-show="!open" class="text-sm text-gray-400 italic">مغلق هذا اليوم</div>
                        </div>
                    @endforeach
                </div>

                <div class="mt-6 flex justify-end">
                    <button type="submit" class="px-6 py-2.5 bg-primary-600 hover:bg-primary-700 text-white text-sm font-semibold rounded-xl transition-colors">
                        حفظ ساعات العمل
                    </button>
                </div>
            </form>
        </div>

        {{-- ─── Tab: SEO ─── --}}
        <div x-show="activeTab === 'seo'" x-cloak class="p-6">
            <form method="POST" action="{{ route('owner.profile.update') }}">
                @csrf @method('PUT')
                <input type="hidden" name="name_ar" value="{{ $business->name_ar }}">
                <input type="hidden" name="category_id" value="{{ $business->category_id }}">

                <div class="space-y-5 max-w-2xl">
                    <div>
                        <label for="meta_title" class="block text-sm font-semibold text-gray-700 mb-1.5">
                            عنوان SEO
                            <span class="text-gray-400 font-normal">(max 70 حرف)</span>
                        </label>
                        <input type="text" id="meta_title" name="meta_title" maxlength="70"
                               value="{{ old('meta_title', $business->meta_title) }}"
                               placeholder="{{ $business->name_ar }} في قلقيلية"
                               class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-primary-500 transition-all">
                        <p class="text-xs text-gray-400 mt-1">إذا تركته فارغاً سيُستخدم اسم المتجر تلقائياً</p>
                    </div>

                    <div>
                        <label for="meta_description" class="block text-sm font-semibold text-gray-700 mb-1.5">
                            وصف SEO
                            <span class="text-gray-400 font-normal">(max 160 حرف)</span>
                        </label>
                        <textarea id="meta_description" name="meta_description" maxlength="160" rows="3"
                                  placeholder="وصف مختصر يظهر في نتائج البحث..."
                                  class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-primary-500 resize-none transition-all"
                        >{{ old('meta_description', $business->meta_description) }}</textarea>
                    </div>
                </div>

                <div class="mt-6 flex justify-end">
                    <button type="submit" class="px-6 py-2.5 bg-primary-600 hover:bg-primary-700 text-white text-sm font-semibold rounded-xl transition-colors">
                        حفظ إعدادات SEO
                    </button>
                </div>
            </form>
        </div>

    </div>

</div>

@endsection
