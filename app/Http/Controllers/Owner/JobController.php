<?php

/*
|--------------------------------------------------------------------------
| Owner\JobController — إدارة الوظائف
|--------------------------------------------------------------------------
*/

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Business;
use App\Models\Job;
use App\Models\JobApplication;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class JobController extends Controller
{
    private function getBusiness(): ?Business
    {
        return Business::where('owner_id', Auth::id())->first();
    }

    public function index(): View
    {
        $business = $this->getBusiness();
        $jobs = Job::where('business_id', $business?->id)
            ->withCount('applications')
            ->latest()
            ->paginate(15);

        return view('owner.jobs.index', compact('business', 'jobs'));
    }

    public function create(): View
    {
        $business = $this->getBusiness();
        return view('owner.jobs.create', compact('business'));
    }

    public function store(Request $request): RedirectResponse
    {
        $business = $this->getBusiness();

        // التحقق من حد الباقة
        $plan     = config("qalqilya.plans.{$business->plan}");
        $jobsUsed = Job::where('business_id', $business->id)->active()->count();
        if ($plan['jobs'] !== PHP_INT_MAX && $jobsUsed >= $plan['jobs']) {
            return back()->with('error', "باقتك الحالية تسمح بـ {$plan['jobs']} وظيفة نشطة فقط. يرجى ترقية باقتك.");
        }

        $data = $request->validate([
            'title'            => ['required', 'string', 'max:150'],
            'department'       => ['nullable', 'string', 'max:100'],
            'description'      => ['required', 'string'],
            'requirements'     => ['nullable', 'string'],
            'job_type'         => ['required', 'in:full_time,part_time,freelance,internship'],
            'experience'       => ['required', 'in:entry,junior,mid,senior,any'],
            'salary_min'       => ['nullable', 'numeric', 'min:0'],
            'salary_max'       => ['nullable', 'numeric', 'min:0'],
            'salary_negotiable'=> ['boolean'],
            'apply_via'        => ['required', 'in:form,whatsapp,email,external'],
            'apply_whatsapp'   => ['nullable', 'string'],
            'apply_email'      => ['nullable', 'email'],
            'apply_url'        => ['nullable', 'url'],
            'positions_count'  => ['integer', 'min:1'],
            'expires_at'       => ['required', 'date', 'after:today'],
        ], [
            'title.required'      => 'عنوان الوظيفة مطلوب.',
            'description.required'=> 'وصف الوظيفة مطلوب.',
            'expires_at.required' => 'تاريخ انتهاء الوظيفة مطلوب.',
            'expires_at.after'    => 'تاريخ الانتهاء يجب أن يكون في المستقبل.',
        ]);

        $data['business_id']       = $business->id;
        $data['salary_negotiable'] = $request->boolean('salary_negotiable');
        $data['status']            = 'active';

        Job::create($data);

        return redirect()->route('owner.jobs.index')
            ->with('success', 'تم نشر الوظيفة بنجاح.');
    }

    public function edit(int $id): View
    {
        $business = $this->getBusiness();
        $job = Job::where('business_id', $business?->id)->findOrFail($id);
        return view('owner.jobs.edit', compact('business', 'job'));
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $business = $this->getBusiness();
        $job = Job::where('business_id', $business?->id)->findOrFail($id);

        $data = $request->validate([
            'title'       => ['required', 'string', 'max:150'],
            'description' => ['required', 'string'],
            'job_type'    => ['required', 'in:full_time,part_time,freelance,internship'],
            'expires_at'  => ['required', 'date'],
            'status'      => ['required', 'in:active,closed,draft'],
        ]);

        $job->update($data);

        return back()->with('success', 'تم تحديث الوظيفة.');
    }

    public function destroy(int $id): RedirectResponse
    {
        $business = $this->getBusiness();
        Job::where('business_id', $business?->id)->findOrFail($id)->delete();

        return back()->with('success', 'تم حذف الوظيفة.');
    }

    public function applications(int $id): View
    {
        $business = $this->getBusiness();
        $job = Job::where('business_id', $business?->id)
            ->withCount('applications')
            ->findOrFail($id);

        $applications = JobApplication::where('job_id', $id)
            ->latest()
            ->paginate(20);

        return view('owner.jobs.applications', compact('business', 'job', 'applications'));
    }

    public function updateApplication(Request $request, int $jobId, int $id): RedirectResponse
    {
        $business = $this->getBusiness();
        $app = JobApplication::whereHas('job', fn($q) => $q->where('business_id', $business?->id))
            ->where('job_id', $jobId)
            ->findOrFail($id);

        $app->update([
            'status'         => $request->input('status'),
            'employer_notes' => $request->input('employer_notes'),
        ]);

        return back()->with('success', 'تم تحديث حالة الطلب.');
    }
}
