<?php

namespace App\Service\Public;

use App\Models\ListeningHistory;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class HistoryService
{
    public function getHistoryPageData(User $user, int $perPage = 30): array
    {
        return [
            'history' => $this->getPaginatedHistory($user, $perPage),
            ...$this->getUserStats($user),
        ];
    }

    public function getPaginatedHistory(User $user, int $perPage = 30): LengthAwarePaginator
    {
        $history = ListeningHistory::with([
            'track.author',
            'track.album',
        ])
            ->ofUser($user->id)
            ->recent()
            ->paginate($perPage);

        $history->getCollection()->transform(function (ListeningHistory $entry) {
            $entry->listened_percent = $entry->listenedPercent();

            return $entry;
        });

        return $history;
    }

    public function getUserStats(User $user): array
    {
        $stats = ListeningHistory::ofUser($user->id)
            ->selectRaw('COUNT(*) as total_plays')
            ->selectRaw('COALESCE(SUM(played_duration_ms), 0) as total_ms')
            ->selectRaw('COUNT(DISTINCT track_id) as unique_tracks')
            ->first();

        $totalMs = (int) ($stats->total_ms ?? 0);
        $totalMin = intdiv($totalMs, 60000);
        $totalHours = intdiv($totalMin, 60);
        $remainMin = $totalMin % 60;

        return [
            'totalPlays' => (int) ($stats->total_plays ?? 0),
            'totalMs' => $totalMs,
            'uniqueTracks' => (int) ($stats->unique_tracks ?? 0),
            'totalMin' => $totalMin,
            'totalHours' => $totalHours,
            'remainMin' => $remainMin,
        ];
    }
}
