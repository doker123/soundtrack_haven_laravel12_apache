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

    public function index(): View
    {
        $tracks = Track::with(["author", "album", "status"])
            ->latest()
            ->paginate(20);

        return view("admin.tracks.index", compact("tracks"));
    }


    public function create(): View
    {
        $authors = Author::all();
        $albums = Album::all();
        $statuses = Status::all();

        return view(
            "admin.tracks.create",
            compact("authors", "albums", "statuses"),
        );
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


    public function show(Track $track)
    {
        $track->load(["author", "album.author", "status"]);

        return view("admin.tracks.show", compact("track"));
    }


    public function edit(Track $track): View
    {
        $authors = Author::all();
        $albums = Album::all();
        $statuses = Status::all();

        return view(
            "admin.tracks.edit",
            compact("track", "albums", "authors", "statuses"),
        );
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
