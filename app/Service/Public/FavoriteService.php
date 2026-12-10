<?php

namespace App\Service\Public;

use App\Models\Track;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class FavoriteService
{
    public function getPaginatedFavorites(User $user, int $perPage = 30): LengthAwarePaginator
    {
        return $user->favoriteTracks()
            ->with(['author', 'album'])
            ->paginate($perPage);
    }

    public function toggleFavorite(User $user, Track $track): bool
    {
        $changes = $user->favoriteTracks()->toggle($track->id);

        return count($changes['attached']) > 0;
    }
}
