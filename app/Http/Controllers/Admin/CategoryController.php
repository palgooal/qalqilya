<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(): View
    {
        $categories = Category::withCount('businesses')->orderBy('sort_order')->get();
        return view('admin.categories.index', compact('categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name_ar'    => ['required', 'string', 'max:100'],
            'name_en'    => ['nullable', 'string', 'max:100'],
            'icon'       => ['nullable', 'string', 'max:50'],
            'color'      => ['nullable', 'string', 'max:7'],
            'is_active'  => ['boolean'],
        ]);

        $data['slug']       = Str::slug($data['name_en'] ?? $data['name_ar']) . '-' . time();
        $data['sort_order'] = Category::max('sort_order') + 1;
        $data['is_active']  = $request->boolean('is_active', true);

        Category::create($data);

        Cache::forget('aq:categories:filter');
        Cache::forget('aq:home:categories');

        return back()->with('success', 'تم إضافة التصنيف.');
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $data = $request->validate([
            'name_ar'   => ['required', 'string', 'max:100'],
            'name_en'   => ['nullable', 'string', 'max:100'],
            'icon'      => ['nullable', 'string', 'max:50'],
            'color'     => ['nullable', 'string', 'max:7'],
            'is_active' => ['boolean'],
        ]);

        $data['is_active'] = $request->boolean('is_active', true);
        Category::findOrFail($id)->update($data);

        Cache::forget('aq:categories:filter');
        Cache::forget('aq:home:categories');

        return back()->with('success', 'تم تحديث التصنيف.');
    }

    public function destroy(int $id): RedirectResponse
    {
        $category = Category::findOrFail($id);

        if ($category->businesses_count > 0) {
            return back()->with('error', 'لا يمكن حذف تصنيف يحتوي على متاجر.');
        }

        $category->delete();
        Cache::forget('aq:categories:filter');

        return back()->with('success', 'تم حذف التصنيف.');
    }

    public function reorder(Request $request): JsonResponse
    {
        foreach ($request->input('order', []) as $position => $id) {
            Category::where('id', $id)->update(['sort_order' => $position + 1]);
        }

        Cache::forget('aq:home:categories');
        return response()->json(['success' => true]);
    }
}
