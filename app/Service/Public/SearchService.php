<?php

namespace App\Service\Public;

use App\Models\Album;
use App\Models\Author;
use App\Models\Playlist;
use App\Models\Track;
use App\Models\User;

class SearchService
{
    public function search(string $rawQuery, string $type = 'all', ?User $user = null): array
    {
        $query = trim($rawQuery);

        if (!in_array($type, ['all', 'tracks', 'albums', 'authors', 'playlists'], true)) {
            $type = 'all';
        }

        $tracks = collect();
        $albums = collect();
        $authors = collect();
        $playlists = collect();
        $counts = ['tracks' => 0, 'albums' => 0, 'authors' => 0, 'playlists' => 0, 'total' => 0];

        if (mb_strlen($query) < 2) {
            return compact('query', 'type', 'counts', 'tracks', 'albums', 'authors', 'playlists');
        }

        $term = "%{$query}%";

        $tracksQuery = Track::published()
            ->with(['author', 'album'])
            ->where(fn ($q) => $q->where('title', 'like', $term)
                ->orWhereHas('author', fn ($a) => $a->where('name', 'like', $term)))
            ->latest('id');

        $albumsQuery = Album::published()
            ->with('author')
            ->withCount('tracks')
            ->where(fn ($q) => $q->where('title', 'like', $term)
                ->orWhere('description', 'like', $term)
                ->orWhereHas('author', fn ($a) => $a->where('name', 'like', $term)))
            ->latest('id');

        $authorsQuery = Author::where(fn ($q) => $q->where('name', 'like', $term)
            ->orWhere('bio', 'like', $term))
            ->withCount(['albums', 'tracks'])
            ->latest('id');

        $playlistsQuery = Playlist::with('user')
            ->withCount('tracks')
            ->where(fn ($q) => $q->where('title', 'like', $term)
                ->orWhere('description', 'like', $term))
            ->where(fn ($q) => $q->where('is_public', true)
                ->when($user, fn ($u) => $u->orWhere('user_id', $user->id)))
            ->latest('id');

        $counts = [
            'tracks' => $tracksQuery->count(),
            'albums' => $albumsQuery->count(),
            'authors' => $authorsQuery->count(),
            'playlists' => $playlistsQuery->count(),
        ];
        $counts['total'] = array_sum($counts);

        if ($type === 'tracks') {
            $tracks = $tracksQuery->paginate(20)->withQueryString();
        } elseif ($type === 'albums') {
            $albums = $albumsQuery->paginate(15)->withQueryString();
        } elseif ($type === 'authors') {
            $authors = $authorsQuery->paginate(18)->withQueryString();
        } elseif ($type === 'playlists') {
            $playlists = $playlistsQuery->paginate(15)->withQueryString();
        } else {
            $tracks = $tracksQuery->take(9)->get();
            $albums = $albumsQuery->take(5)->get();
            $authors = $authorsQuery->take(6)->get();
            $playlists = $playlistsQuery->take(5)->get();
        }

        return compact('query', 'type', 'counts', 'tracks', 'albums', 'authors', 'playlists');
    }
}
