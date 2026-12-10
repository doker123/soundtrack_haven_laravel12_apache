<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Track;
use App\Models\Album;
use App\Models\Status;
use App\Models\Author;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use App\Http\Requests\Admin\StoreTrackRequest;
use App\Http\Requests\Admin\UpdateTrackRequest;
use App\Service\Admin\TrackService;

class TrackController extends Controller
{

    public function index(TrackService $trackService): View
    {
        $tracks = $trackService->getPaginatedTracks(20);

        return view("admin.tracks.index", compact("tracks"));
    }


    public function create(TrackService $trackService): View
    {
        return view('admin.tracks.create', $trackService->getFormData());
    }


    public function store(StoreTrackRequest $request, TrackService $trackService): RedirectResponse
    {
        $track = $trackService->create(
                $request->validated(),
                $request->file('audio'),
        );

        return redirect()
            ->route("admin.tracks.show", $track)
            ->with("success", "Трек создан");
    }


    public function show(Track $track, TrackService $trackService): View
    {
        $track = $trackService->getTrackDetails($track);
        return view('admin.tracks.show', compact('track'));
    }


    public function edit(Track $track, TrackService $trackService): View
    {
        return view('admin.tracks.edit', [
            'track' => $track,
            ...$trackService->getFormData(),
        ]);
    }


    public function update(UpdateTrackRequest $request, Track $track, TrackService $trackService): RedirectResponse
    {
        $trackService->update(
            $track,
            $request->validated(),
            $request->file('audio'),
        );

        return redirect()
            ->route("admin.tracks.show", $track)
            ->with("success", "Трек изменён");
    }


    public function destroy(Track $track, TrackService $trackService,): RedirectResponse
    {
        $trackService->delete($track);

        return redirect()
            ->route("admin.tracks.index")
            ->with("success", "Трек удален!");
    }
}
