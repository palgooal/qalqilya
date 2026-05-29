<?php

/*
|--------------------------------------------------------------------------
| Owner\ProfileController — تعديل بيانات المتجر
|--------------------------------------------------------------------------
| edit         → GET  /dashboard/profile
| update       → PUT  /dashboard/profile
| updateHours  → PUT  /dashboard/profile/hours
*/

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Http\Requests\Owner\UpdateProfileRequest;
use App\Models\Business;
use App\Models\BusinessHour;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /** صفحة تعديل بيانات المتجر */
    public function edit(): View|RedirectResponse
    {
        $business = $this->getOwnerBusiness();
        if (!$business) {
            return redirect()->route('businesses.create');
        }

        $business->load(['category', 'subCategory', 'hours', 'tags']);
        $categories = Category::active()->with('subCategories')->get();
        $areas      = config('qalqilya.areas', []);

        return view('owner.profile.edit', compact('business', 'categories', 'areas'));
    }

    /** حفظ تعديلات بيانات المتجر */
    public function update(UpdateProfileRequest $request): RedirectResponse
    {
        $business = $this->getOwnerBusiness();
        if (!$business) {
            return redirect()->route('businesses.create');
        }

        $data = $request->validated();

        // معالجة صورة الغلاف
        if ($request->hasFile('cover_image')) {
            if ($business->cover_image) {
                Storage::disk('public')->delete($business->cover_image);
            }
            $data['cover_image'] = $request->file('cover_image')
                ->store('businesses/covers', 'public');
        }

        // معالجة الشعار
        if ($request->hasFile('logo')) {
            if ($business->logo) {
                Storage::disk('public')->delete($business->logo);
            }
            $data['logo'] = $request->file('logo')
                ->store('businesses/logos', 'public');
        }

        $business->update($data);

        // إذا كان المتجر مرفوضاً وتم تعديله → إعادة للمراجعة
        if ($business->status === 'rejected') {
            $business->update([
                'status'           => 'pending',
                'rejection_reason' => null,
            ]);
        }

        return back()->with('success', 'تم حفظ بيانات المتجر بنجاح.');
    }

    /** تحديث ساعات العمل */
    public function updateHours(Request $request): RedirectResponse
    {
        $business = $this->getOwnerBusiness();
        if (!$business) {
            return redirect()->route('businesses.create');
        }

        $days = $request->input('hours', []);

        foreach (range(0, 6) as $day) {
            $dayData = $days[$day] ?? [];

            BusinessHour::updateOrCreate(
                ['business_id' => $business->id, 'day_of_week' => $day],
                [
                    'is_open'    => isset($dayData['is_open']),
                    'open_time'  => $dayData['open_time']  ?? null,
                    'close_time' => $dayData['close_time'] ?? null,
                    'has_break'  => isset($dayData['has_break']),
                    'break_start'=> $dayData['break_start'] ?? null,
                    'break_end'  => $dayData['break_end']   ?? null,
                    'notes'      => $dayData['notes']       ?? null,
                ]
            );
        }

        return back()->with('success', 'تم حفظ ساعات العمل بنجاح.');
    }

    /** Helper: جلب متجر المستخدم الحالي */
    private function getOwnerBusiness(): ?Business
    {
        return Business::where('owner_id', Auth::id())->first();
    }
}
