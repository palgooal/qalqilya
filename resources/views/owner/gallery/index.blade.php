{{--
|--------------------------------------------------------------------------
| معرض الصور — owner/gallery/index.blade.php
|--------------------------------------------------------------------------
--}}

@extends('layouts.owner', ['business' => $business])

@section('title', 'معرض الصور')
@section('page-title', 'معرض الصور')

@section('content')

<div class="space-y-6">

    {{-- ─── رفع صور جديدة ─── --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-sm font-bold text-gray-800">
                الصور الحالية
                <span class="text-gray-400 font-normal">({{ $gallery->count() }} / {{ $imageLimit }})</span>
            </h3>
        </div>

        {{-- رفع صور --}}
        @if($gallery->count() < $imageLimit)
            <form method="POST" action="{{ route('owner.gallery.store') }}" enctype="multipart/form-data"
                  x-data="{ files: [], dragging: false }" class="mb-6">
                @csrf

                {{-- منطقة السحب والإفلات --}}
                <label
                    for="images"
                    @dragover.prevent="dragging = true"
                    @dragleave.prevent="dragging = false"
                    @drop.prevent="dragging = false; files = Array.from($event.dataTransfer.files)"
                    :class="dragging ? 'border-primary-400 bg-primary-50' : 'border-gray-200 hover:border-primary-300'"
                    class="flex flex-col items-center justify-center gap-3 w-full border-2 border-dashed rounded-2xl p-8 cursor-pointer transition-colors text-center"
                >
                    <svg class="w-10 h-10 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                            d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    <div>
                        <p class="text-sm font-semibold text-gray-700">اسحب الصور هنا أو اضغط للاختيار</p>
                        <p class="text-xs text-gray-400 mt-1">JPG, PNG, WebP — الحد الأقصى 2MB للصورة</p>
                    </div>
                    <template x-if="files.length > 0">
                        <p class="text-sm text-primary-600 font-semibold" x-text="`تم اختيار ${files.length} صورة`"></p>
                    </template>
                    <input id="images" type="file" name="images[]" multiple accept="image/*"
                           class="sr-only"
                           @change="files = Array.from($event.target.files)"
                           :max="{{ $imageLimit - $gallery->count() }}">
                </label>

                @error('images') <p class="mt-2 text-xs text-red-600">{{ $message }}</p> @enderror
                @error('images.*') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror

                <div class="mt-4 flex justify-end">
                    <button type="submit" x-show="files.length > 0"
                            class="px-5 py-2.5 bg-primary-600 hover:bg-primary-700 text-white text-sm font-semibold rounded-xl transition-colors">
                        رفع الصور
                    </button>
                </div>
            </form>
        @else
            <div class="mb-4 p-3 bg-amber-50 border border-amber-200 text-amber-700 text-sm rounded-xl">
                وصلت للحد الأقصى لباقتك ({{ $imageLimit }} صور). احذف صوراً أو
                <a href="{{ route('owner.dashboard') }}" class="underline font-semibold">رقّ باقتك</a>.
            </div>
        @endif

        {{-- شبكة الصور --}}
        @if($gallery->isNotEmpty())
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-4">
                @foreach($gallery as $image)
                    <div class="group relative aspect-square rounded-xl overflow-hidden bg-gray-100 border border-gray-200">
                        <img src="{{ Storage::url($image->image_path) }}"
                             alt="صورة المتجر"
                             class="w-full h-full object-cover">
                        {{-- زر الحذف --}}
                        <form method="POST" action="{{ route('owner.gallery.destroy', $image->id) }}"
                              onsubmit="return confirm('حذف هذه الصورة؟')"
                              class="absolute top-2 left-2 opacity-0 group-hover:opacity-100 transition-opacity">
                            @csrf @method('DELETE')
                            <button type="submit"
                                    class="w-7 h-7 bg-red-500 hover:bg-red-600 text-white rounded-full flex items-center justify-center shadow">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                            </button>
                        </form>
                    </div>
                @endforeach
            </div>
        @else
            <p class="text-sm text-gray-400 text-center py-8">لا توجد صور بعد — ارفع أولى صور منشأتك!</p>
        @endif
    </div>

</div>

@endsection
