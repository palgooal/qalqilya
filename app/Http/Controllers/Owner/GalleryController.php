<?php

/*
|--------------------------------------------------------------------------
| Owner\GalleryController — إدارة معرض صور المتجر
|--------------------------------------------------------------------------
*/

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Business;
use App\Models\BusinessGallery;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class GalleryController extends Controller
{
    private function getBusiness(): ?Business
    {
        return Business::where('owner_id', Auth::id())->first();
    }

    public function index(): View
    {
        $business = $this->getBusiness();
        $gallery  = BusinessGallery::where('business_id', $business?->id)
            ->orderBy('sort_order')
            ->get();

        // حد الصور حسب الباقة
        $imageLimit = config("qalqilya.plans.{$business->plan}.images", 1);

        return view('owner.gallery.index', compact('business', 'gallery', 'imageLimit'));
    }

    public function store(Request $request): RedirectResponse
    {
        $business   = $this->getBusiness();
        $imageLimit = config("qalqilya.plans.{$business->plan}.images", 1);
        $current    = BusinessGallery::where('business_id', $business->id)->count();

        $request->validate([
            'images'   => ['required', 'array', "max:{$imageLimit}"],
            'images.*' => ['image', 'max:2048', 'mimes:jpg,jpeg,png,webp'],
        ], [
            'images.required' => 'اختر صورة واحدة على الأقل.',
            'images.max'      => "باقتك تسمح بـ {$imageLimit} صور فقط.",
            'images.*.image'  => 'الملف يجب أن يكون صورة.',
            'images.*.max'    => 'الصورة لا تتجاوز 2MB.',
        ]);

        $remaining = $imageLimit - $current;
        if ($remaining <= 0) {
            return back()->with('error', "وصلت للحد الأقصى ({$imageLimit} صور). احذف صوراً أو رقّ باقتك.");
        }

        $uploaded   = 0;
        $nextOrder  = BusinessGallery::where('business_id', $business->id)->max('sort_order') + 1;

        foreach (array_slice($request->file('images'), 0, $remaining) as $file) {
            $path = $file->store("businesses/{$business->id}/gallery", 'public');

            BusinessGallery::create([
                'business_id' => $business->id,
                'image_path'  => $path,
                'sort_order'  => $nextOrder++,
                'created_at'  => now(),
            ]);
            $uploaded++;
        }

        return back()->with('success', "تم رفع {$uploaded} صورة بنجاح.");
    }

    public function destroy(int $id): RedirectResponse
    {
        $business = $this->getBusiness();
        $image    = BusinessGallery::where('business_id', $business?->id)->findOrFail($id);

        Storage::disk('public')->delete($image->image_path);
        if ($image->thumbnail_path) {
            Storage::disk('public')->delete($image->thumbnail_path);
        }
        $image->delete();

        return back()->with('success', 'تم حذف الصورة.');
    }

    /** إعادة ترتيب الصور (AJAX) */
    public function reorder(Request $request): JsonResponse
    {
        $business = $this->getBusiness();

        $request->validate([
            'order'   => ['required', 'array'],
            'order.*' => ['integer'],
        ]);

        foreach ($request->order as $position => $imageId) {
            BusinessGallery::where('business_id', $business?->id)
                ->where('id', $imageId)
                ->update(['sort_order' => $position + 1]);
        }

        return response()->json(['success' => true]);
    }
}
