<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Track;
use App\Service\Public\FavoriteService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class FavoriteController extends Controller
{
    public function index(Request $request, FavoriteService $favoriteService): View
    {
        $tracks = $favoriteService->getPaginatedFavorites($request->user(), 30);

        return view('public.favorites.index', compact('tracks'));
    }

    public function toggle(
        Request $request,
        Track $track,
        FavoriteService $favoriteService
    ): JsonResponse|RedirectResponse {
        $isFavorite = $favoriteService->toggleFavorite($request->user(), $track);

        if ($request->expectsJson()) {
            return response()->json(['favorite' => $isFavorite]);
        }

        return back();
    }
}

