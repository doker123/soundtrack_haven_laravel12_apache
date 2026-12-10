<?php

namespace App\Service\Public;

use App\Models\Track;
use App\Models\User;
use Illuminate\Support\Facades\Storage;

class AudioStreamService
{
    public function getStreamData(Track $track): array
    {
        if (!$track->status || $track->status->name !== 'published') {
            abort(403, 'Трек не доступен для прослушивания');
        }

        if (
            !$track->storage_key ||
            !Storage::disk('local')->exists($track->storage_key)
        ) {
            abort(404, 'Аудиофайл не найден на сервере.');
        }

        $disk = Storage::disk('local');

        return [
            'path' => $disk->path($track->storage_key),
            'mimeType' => $disk->mimeType($track->storage_key) ?: ($track->mime_type ?? 'audio/mpeg'),
        ];
    }

    public function recordListeningHistory(User $user, Track $track, int $playedDurationMs): void
    {
        $user->listeningHistory()->create([
            'track_id' => $track->id,
            'played_duration_ms' => $playedDurationMs,
            'played_at' => now(),
        ]);
    }
}
