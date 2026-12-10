<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use Illuminate\View\View;
use App\Service\Public\HomeService;

class HomeController extends Controller
{
    public function index(HomeService $homeService): View
    {
        return view('public.home', $homeService->getHomePageData());
    }
}
