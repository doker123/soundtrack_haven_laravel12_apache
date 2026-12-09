<?php

namespace App\Service\Admin;

use App\Models\Album;
use App\Models\Author;
use App\Models\BanAppeal;
use App\Models\Playlist;
use App\Models\Track;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class DashboardService
{
    public function getStatistics(): array
    {
        $activeThreshold = now()->subMinutes(5)->timestamp;

        return [
            "tracksCount" => Track::count(),

            "playlistsCount" => Playlist::count(),

            "albumsCount" => Album::count(),

            "authorsCount" => Author::count(),

            "usersCount" => User::count(),

            "onlineUsersCount" => DB::table("sessions")
                ->whereNotNull("user_id")
                ->where("last_activity", ">=", $activeThreshold)
                ->distinct("user_id")
                ->count("user_id"),

            "unbannedUsersCount" => User::whereDoesntHave(
                "bans",
                fn($query) => $query->active(),
            )->count(),

            "pendingAppealsCount" => BanAppeal::where(
                "status",
                "pending",
            )->count(),
        ];
    }
}
