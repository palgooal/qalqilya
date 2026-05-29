<?php

namespace App\Http\Controllers\Public;

/*
|--------------------------------------------------------------------------
| CategoryController — صفحات التصنيفات
|--------------------------------------------------------------------------
| show → GET /category/{slug} — صفحة تصنيف مع متاجره (SEO-ready)
|
| ملاحظة: يُبنى بالكامل في TASK-073
*/

use App\Http\Controllers\Controller;

class CategoryController extends Controller
{
    public function show(string $slug)
    {
        // TODO: TASK-073 — صفحة تصنيف SEO-ready
        return view('public.categories.show');
    }
}
