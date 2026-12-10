<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Service\Public\HistoryService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HistoryController extends Controller
{
    public function index(Request $request, HistoryService $historyService): View
    {
        $data = $historyService->getHistoryPageData($request->user(), 30);

        return view('public.history.index', $data);
    }
}
