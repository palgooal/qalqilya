{{--
|--------------------------------------------------------------------------
| إدارة التصنيفات — admin/categories/index.blade.php
|--------------------------------------------------------------------------
--}}

@extends('layouts.admin')

@section('title', 'التصنيفات')
@section('page-title', 'إدارة التصنيفات')

@php $pendingCount = \App\Models\Business::where('status','pending')->count(); @endphp

@section('content')

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    {{-- ─── إضافة تصنيف جديد ─── --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 h-fit">
        <h3 class="text-sm font-bold text-gray-800 mb-4">إضافة تصنيف جديد</h3>
        <form method="POST" action="{{ route('admin.categories.store') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">الاسم بالعربية <span class="text-red-500">*</span></label>
                <input type="text" name="name_ar" required placeholder="مثال: مطاعم"
                       class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-primary-500 transition-all">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">الاسم بالإنجليزية</label>
                <input type="text" name="name_en" placeholder="Restaurants" dir="ltr"
                       class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-primary-500 transition-all">
            </div>
            <div class="flex gap-3">
                <div class="flex-1">
                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">الأيقونة (emoji)</label>
                    <input type="text" name="icon" placeholder="🍽️" maxlength="10"
                           class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-primary-500 transition-all text-center text-xl">
                </div>
                <div class="w-24">
                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">اللون</label>
                    <input type="color" name="color" value="#3b82f6"
                           class="w-full h-10 border border-gray-200 rounded-xl cursor-pointer">
                </div>
            </div>
            <label class="flex items-center gap-2 cursor-pointer">
                <input type="checkbox" name="is_active" value="1" checked
                       class="w-4 h-4 rounded border-gray-300 text-primary-600">
                <span class="text-sm text-gray-700">تصنيف نشط</span>
            </label>
            <button type="submit" class="w-full py-2.5 bg-primary-600 hover:bg-primary-700 text-white text-sm font-semibold rounded-xl transition-colors">
                إضافة التصنيف
            </button>
        </form>
    </div>

    {{-- ─── قائمة التصنيفات ─── --}}
    <div class="lg:col-span-2">
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th class="text-right px-5 py-3.5 text-xs font-bold text-gray-500">التصنيف</th>
                        <th class="text-right px-5 py-3.5 text-xs font-bold text-gray-500">المتاجر</th>
                        <th class="text-right px-5 py-3.5 text-xs font-bold text-gray-500">الحالة</th>
                        <th class="px-5 py-3.5"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @foreach($categories as $category)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-5 py-3.5">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-lg flex items-center justify-center text-xl"
                                         style="background-color: {{ $category->color }}20;">
                                        {{ $category->icon ?? '🏷️' }}
                                    </div>
                                    <span class="font-semibold text-gray-800">{{ $category->name_ar }}</span>
                                </div>
                            </td>
                            <td class="px-5 py-3.5 text-gray-600">{{ $category->businesses_count }}</td>
                            <td class="px-5 py-3.5">
                                <span class="px-2 py-0.5 text-xs font-semibold rounded-full {{ $category->is_active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500' }}">
                                    {{ $category->is_active ? 'نشط' : 'مخفي' }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5">
                                <div class="flex items-center justify-end gap-2">
                                    {{-- حذف --}}
                                    @if($category->businesses_count === 0)
                                        <form method="POST" action="{{ route('admin.categories.destroy', $category->id) }}"
                                              onsubmit="return confirm('حذف هذا التصنيف؟')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="text-xs text-red-500 hover:text-red-700 font-medium transition-colors">
                                                حذف
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-xs text-gray-300">لا يمكن الحذف</span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

</div>

@endsection
