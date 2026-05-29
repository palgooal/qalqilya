<?php

namespace App\Http\Controllers\Public;

/*
|--------------------------------------------------------------------------
| JobController — صفحات الوظائف العامة
|--------------------------------------------------------------------------
| index → GET /jobs          — قائمة الوظائف مع فلاتر
| show  → GET /jobs/{id}     — تفاصيل وظيفة
| apply → POST /jobs/{id}/apply — تقديم طلب وظيفة
|
| ملاحظة: يُبنى بالكامل في TASK-042 و TASK-043
*/

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class JobController extends Controller
{
    public function index(Request $request)
    {
        // TODO: TASK-042 — صفحة الوظائف مع فلاتر
        return view('public.jobs.index');
    }

    public function show(int $id)
    {
        // TODO: TASK-042 — تفاصيل وظيفة
        return view('public.jobs.show');
    }

    public function apply(Request $request, int $id)
    {
        // TODO: TASK-043 — نموذج التقديم + رفع CV
        return redirect()->back()->with('success', 'تم إرسال طلبك بنجاح');
    }
}
