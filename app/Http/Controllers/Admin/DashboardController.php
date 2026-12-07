<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Album;
use App\Models\Author;
use App\Models\BanAppeal;
use App\Models\Playlist;
use App\Models\Track;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    
    public function index()
    {
        
        $tracksCount = Track::count();
        $playlistsCount = Playlist::count();
        $albumsCount = Album::count();
        $authorsCount = Author::count();
        $usersCount = User::count();

        
        
        $activeThreshold = now()->subMinutes(15)->timestamp;

        $onlineUsersCount = DB::table('sessions')
            ->whereNotNull('user_id')
            ->where('last_activity', '>=', $activeThreshold)
            ->distinct('user_id')
            ->count('user_id');

        
        $unbannedUsersCount = User::whereDoesntHave('bans', function ($q) {
            $q->active();
        })->count();

        
        $pendingAppealsCount = BanAppeal::where('status', 'pending')->count();

        return view('admin.dashboard.index', compact(
            'tracksCount',
            'playlistsCount',
            'albumsCount',
            'authorsCount',
            'usersCount',
            'onlineUsersCount',
            'unbannedUsersCount',
            'pendingAppealsCount'
        ));
    }
}
