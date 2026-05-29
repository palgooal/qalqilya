<?php

/*
|--------------------------------------------------------------------------
| Owner\ReviewController — إدارة التقييمات
|--------------------------------------------------------------------------
*/

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Business;
use App\Models\Review;
use App\Models\ReviewReply;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ReviewController extends Controller
{
    private function getBusiness(): ?Business
    {
        return Business::where('owner_id', Auth::id())->first();
    }

    public function index(): View
    {
        $business = $this->getBusiness();

        $reviews = Review::where('business_id', $business?->id)
            ->with(['user', 'reply'])
            ->visible()
            ->latest()
            ->paginate(15);

        return view('owner.reviews.index', compact('business', 'reviews'));
    }

    public function reply(Request $request, int $id): RedirectResponse
    {
        $business = $this->getBusiness();

        $review = Review::where('business_id', $business?->id)
            ->visible()
            ->findOrFail($id);

        // منع الرد المكرر
        if ($review->reply) {
            return back()->with('error', 'لقد رددت على هذا التقييم بالفعل.');
        }

        $request->validate([
            'reply' => ['required', 'string', 'min:5', 'max:500'],
        ], [
            'reply.required' => 'نص الرد مطلوب.',
            'reply.min'      => 'الرد يجب أن يكون 5 أحرف على الأقل.',
            'reply.max'      => 'الرد لا يتجاوز 500 حرف.',
        ]);

        ReviewReply::create([
            'review_id' => $review->id,
            'user_id'   => Auth::id(),
            'reply'     => $request->reply,
        ]);

        return back()->with('success', 'تم إرسال ردك بنجاح.');
    }

    public function deleteReply(int $id): RedirectResponse
    {
        $business = $this->getBusiness();

        $review = Review::where('business_id', $business?->id)->findOrFail($id);

        if ($review->reply) {
            $review->reply->delete();
        }

        return back()->with('success', 'تم حذف الرد.');
    }
}
