<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\ListeningHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class HistoryController extends Controller
{
    public function index(Request $request): View
    {
        $user = Auth::user();

        $history = ListeningHistory::with([
            'track.author',
            'track.album',
        ])
            ->ofUser($user->id)
            ->recent()
            ->paginate(30);

        $history->getCollection()->transform(
            function (ListeningHistory $entry) {
                $entry->listened_percent = $entry->listenedPercent();

                return $entry;
            },
        );

        $totalPlays = ListeningHistory::ofUser($user->id)->count();

        $totalMs = ListeningHistory::ofUser($user->id)
            ->sum('played_duration_ms');

        $totalMin = intdiv((int) $totalMs, 60000);
        $totalHours = intdiv($totalMin, 60);
        $remainMin = $totalMin % 60;

        $uniqueTracks = ListeningHistory::ofUser($user->id)
            ->distinct('track_id')
            ->count('track_id');

        return view('public.history.index', compact(
            'history',
            'totalPlays',
            'totalMs',
            'uniqueTracks',
            'totalMin',
            'totalHours',
            'remainMin',
        ));
    }
}
