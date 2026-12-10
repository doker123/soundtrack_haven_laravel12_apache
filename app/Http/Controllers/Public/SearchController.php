<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;

use App\Service\Public\SearchService;
use Illuminate\Http\Request;

use Illuminate\View\View;

class SearchController extends Controller
{
    public function index(Request $request, SearchService $searchService): View
    {
        $data = $searchService->search(
            (string) $request->input('q', ''),
            (string) $request->input('type', 'all'),
            $request->user()
        );

        return view('public.search.index', $data);
    }
}
