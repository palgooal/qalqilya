<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReviewController extends Controller
{
    public function index(Request $request): View
    {
        $reviews = Review::with(['user', 'business'])
            ->when($request->reported, fn($q) => $q->where('reports_count', '>', 0))
            ->when($request->hidden,   fn($q) => $q->where('is_hidden', true))
            ->withCount('reports')
            ->orderByDesc('reports_count')
            ->latest()
            ->paginate(25)
            ->withQueryString();

        return view('admin.reviews.index', compact('reviews'));
    }

    public function hide(Request $request, int $id): RedirectResponse
    {
        $request->validate(['hidden_reason' => ['nullable', 'string', 'max:200']]);

        Review::findOrFail($id)->update([
            'is_hidden'     => true,
            'hidden_reason' => $request->hidden_reason,
        ]);

        return back()->with('success', 'تم إخفاء التقييم.');
    }

    public function restore(int $id): RedirectResponse
    {
        Review::findOrFail($id)->update([
            'is_hidden'     => false,
            'hidden_reason' => null,
            'reports_count' => 0,
        ]);

        return back()->with('success', 'تم إظهار التقييم وإعادة ضبط البلاغات.');
    }
}
