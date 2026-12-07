<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Album;
use App\Models\Author;
use App\Models\Playlist;
use App\Models\Track;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $latestAlbums = Album::with("author")
            ->published()
            ->latest("release_date")
            ->paginate(10, ['*'], 'albums_page');

        $popularAuthors = Author::withCount(["albums", "tracks"])
            ->orderByDesc("tracks_count")
            ->take(6)
            ->paginate(12, ['*'], 'authors_page');

        $publicPlaylists = Playlist::with("user")
            ->public()
            ->withCount("tracks")
            ->latest()
            ->take(5)
            ->paginate(10, ['*'], 'playlists_page');

        $featuredTracks = Track::with(["author", "album"])
            ->published()
            ->latest()
            ->paginate(10, ['*'], 'tracks_page');

        return view(
            "public.home",
            compact(
                "latestAlbums",
                "popularAuthors",
                "publicPlaylists",
                "featuredTracks",
            ),
        );
    }
}
