<?php

namespace App\Http\Controllers\Public;

/*
|--------------------------------------------------------------------------
| SearchController — البحث العام
|--------------------------------------------------------------------------
| index → GET /search?q=&category=&area=&rating=&open_now=
|
| ملاحظة: يُبنى بالكامل في TASK-061 و TASK-062
*/

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function index(Request $request)
    {
        // TODO: TASK-061 — بحث نصي + Autocomplete
        // TODO: TASK-062 — MeiliSearch Integration
        $query = $request->input('q', '');

        return view('public.search', compact('query'));
    }
}
