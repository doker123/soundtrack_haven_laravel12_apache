<?php

namespace App\Service\Public;

use App\Models\Playlist;
use App\Models\Track;
use App\Models\User;
use DomainException;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class PlaylistService
{
    public function getUserPlaylists(User $user, int $perPage = 12): LengthAwarePaginator
    {
        return $user->playlists()
            ->withCount('tracks')
            ->paginate($perPage);
    }

    public function getPlaylistDetails(Playlist $playlist): Playlist
    {
        return $playlist->load(['user', 'tracks.author', 'tracks.album']);
    }

    public function create(User $user, array $data, ?UploadedFile $cover = null): Playlist
    {
        $coverPath = $cover?->store('covers/playlists', 'public');

        return $user->playlists()->create([
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'cover_path' => $coverPath,
            'is_public' => $data['is_public'] ?? false,
        ]);
    }

    public function update(Playlist $playlist, array $data, ?UploadedFile $cover = null): Playlist
    {
        if ($cover) {
            $this->deleteCover($playlist);
            $playlist->cover_path = $cover->store('covers/playlists', 'public');
        }

        $playlist->title = $data['title'];
        $playlist->description = $data['description'] ?? null;
        $playlist->is_public = (bool) ($data['is_public'] ?? false);
        $playlist->save();

        return $playlist;
    }

    public function delete(Playlist $playlist): void
    {
        $this->deleteCover($playlist);
        $playlist->delete();
    }

    public function addTrack(Playlist $playlist, int $trackId): void
    {
        if ($playlist->tracks()->where('track_id', $trackId)->exists()) {
            throw new DomainException('Трек уже есть в этом плейлисте.');
        }

        $nextPosition = ($playlist->tracks()->max('position') ?? 0) + 1;

        $playlist->tracks()->attach($trackId, ['position' => $nextPosition]);
    }

    public function removeTrack(Playlist $playlist, Track $track): void
    {
        $playlist->tracks()->detach($track->id);
    }

    private function deleteCover(Playlist $playlist): void
    {
        if ($playlist->cover_path && Storage::disk('public')->exists($playlist->cover_path)) {
            Storage::disk('public')->delete($playlist->cover_path);
        }
    }
}
