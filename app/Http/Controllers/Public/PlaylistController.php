<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Http\Requests\Public\AddPlaylistTrackRequest;
use App\Http\Requests\Public\StorePlaylistRequest;
use App\Http\Requests\Public\UpdatePlaylistRequest;
use App\Models\Playlist;
use App\Models\Track;
use App\Service\Public\PlaylistService;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PlaylistController extends Controller
{
    public function index(Request $request, PlaylistService $playlistService): View
    {
        $playlists = $playlistService->getUserPlaylists($request->user(), 12);

        return view('public.playlists.index', compact('playlists'));
    }

    public function create(): View
    {
        return view('public.playlists.create');
    }

    public function store(StorePlaylistRequest $request, PlaylistService $playlistService): RedirectResponse {
        $playlist = $playlistService->create(
            $request->user(),
            $request->validated(),
            $request->file('cover')
        );

        return redirect()
            ->route('public.playlists.show', $playlist)
            ->with('success', 'Плейлист создан!');
    }

    public function show(Playlist $playlist, PlaylistService $playlistService): View
    {
        $this->authorize('view', $playlist);

        $playlist = $playlistService->getPlaylistDetails($playlist);

        return view('public.playlists.show', compact('playlist'));
    }

    public function edit(Playlist $playlist): View
    {
        $this->authorize('update', $playlist);

        return view('public.playlists.edit', compact('playlist'));
    }

    public function update(UpdatePlaylistRequest $request, Playlist $playlist, PlaylistService $playlistService): RedirectResponse {
        $this->authorize('update', $playlist);

        $data = $request->validated();
        $data['is_public'] = $request->boolean('is_public');

        $playlistService->update(
            $playlist,
            $data,
            $request->file('cover')
        );

        return redirect()
            ->route('public.playlists.show', $playlist)
            ->with('success', 'Плейлист обновлен!');
    }

    public function destroy(Playlist $playlist, PlaylistService $playlistService): RedirectResponse
    {
        $this->authorize('delete', $playlist);

        $playlistService->delete($playlist);

        return redirect()
            ->route('public.playlists.index')
            ->with('success', 'Плейлист удален.');
    }

    public function addTrack(AddPlaylistTrackRequest $request, Playlist $playlist, PlaylistService $playlistService): RedirectResponse
    {
        try {
            $playlistService->addTrack($playlist, (int) $request->validated('track_id'));
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', 'Трек добавлен в плейлист.');
    }

    public function removeTrack(Playlist $playlist, Track $track, PlaylistService $playlistService): RedirectResponse
    {
        $this->authorize('update', $playlist);

        $playlistService->removeTrack($playlist, $track);

        return back()->with('success', 'Трек удален из плейлиста.');
    }
}
