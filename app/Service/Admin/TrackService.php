<?php

namespace App\Service\Admin;

use App\Models\Track;
use App\Models\Album;
use App\Models\Author;
use App\Models\Status;
use FFMpeg\FFProbe;
use Illuminate\Http\UploadedFile;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class TrackService
{
    public function getPaginatedTracks(int $perPage = 20): LengthAwarePaginator
    {
        return Track::with(['author', 'album', 'status'])
            ->latest()
            ->paginate($perPage);
    }

    public function getFormData(): array
    {
        return [
            'authors' => Author::orderBy('name')->get(),
            'albums' => Album::orderBy('title')->get(),
            'statuses' => Status::all(),
        ];
    }
    public function getTrackDetails(Track $track): Track
    {
        return $track->load(['author', 'album.author', 'status']);
    }

    public function create(array $data, UploadedFile $audio,): Track
    {
        $storageKey = $audio->store('tracks', 'local');

        $data['storage_key'] = $storageKey;
        $data['mime_type'] = $audio->getMimeType();
        $data['file_size'] = $audio->getSize();
        $data['duration_ms'] = $this->resolveDurationMs($storageKey);

        return Track::create($data);
    }
    public function update(Track $track, array $data,?UploadedFile $audio = null,): Track
    {
        if ($audio) {
            $oldStorageKey = $track->storage_key;
            $storageKey = $audio->store('tracks', 'local');

            $data['storage_key'] = $storageKey;
            $data['mime_type'] = $audio->getMimeType();
            $data['file_size'] = $audio->getSize();
            $data['duration_ms'] = $this->resolveDurationMs($storageKey);

            if ($oldStorageKey) {
                Storage::disk('local')->delete($oldStorageKey);
            }

        } else {
            unset($data['storage_key']);
            unset($data['mime_type']);
            unset($data['file_size']);
            unset($data['duration_ms']);
            }
        $track->update($data);
        return $track;
    }
    public function delete(Track $track): void
    {
        if ($track->storage_key) {
            Storage::disk('local')->delete($track->storage_key);
        }
        $track->delete();
    }
    private function resolveDurationMs(string $storageKey): ?int
    {
        try {
            $ffprobe = FFProbe::create([
                'ffprobe.binaries' => env('FFPROBE_BINARIES', 'ffprobe'),
            ]);

            $seconds = (float) $ffprobe
                ->format(Storage::disk('local')->path($storageKey))
                ->get('duration');

            return (int) round($seconds * 1000);
        } catch (\Throwable $exception) {
            Log::warning('FFProbe не смог определить длительность трека', [
                'file' => $storageKey,
                'error' => $exception->getMessage(),
            ]);
            return null;
        }
    }
}
