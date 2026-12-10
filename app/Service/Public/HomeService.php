<?php

namespace App\Service\Public;

use App\Models\Album;
use App\Models\Author;
use App\Models\Playlist;
use App\Models\Track;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class HomeService
{
    public function getHomePageData(): array
    {
        return [
            'latestAlbums' => $this->getLatestAlbums(),
            'popularAuthors' => $this->getPopularAuthors(),
            'publicPlaylists' => $this->getPublicPlaylists(),
            'featuredTracks' => $this->getFeaturedTracks(),
        ];
    }

    private function getLatestAlbums(): LengthAwarePaginator
    {
        return Album::with('author')
            ->published()
            ->latest('release_date')
            ->paginate(10, ['*'], 'albums_page');
    }

    private function getPopularAuthors(): LengthAwarePaginator
    {
        return Author::withCount(['albums', 'tracks'])
            ->orderByDesc('tracks_count')
            ->paginate(12, ['*'], 'authors_page');
    }

    private function getPublicPlaylists(): LengthAwarePaginator
    {
        return Playlist::with('user')
            ->public()
            ->withCount('tracks')
            ->latest()
            ->paginate(10, ['*'], 'playlists_page');
    }

    private function getFeaturedTracks(): LengthAwarePaginator
    {
        return Track::with(['author', 'album'])
            ->published()
            ->latest()
            ->paginate(10, ['*'], 'tracks_page');
    }
}
