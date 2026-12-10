<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Album;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use App\Http\Requests\Admin\StoreAlbumRequest;
use App\Http\Requests\Admin\UpdateAlbumRequest;
use App\Service\Admin\AlbumService;

class AlbumController extends Controller
{

    public function index(AlbumService $albumService): View
    {
        $album = $albumService->getPaginatedAlbum(12);
        return view("admin.albums.index", compact("album"));
    }


    public function create(AlbumService $albumService): View
    {
        return view('admin.albums.create', $albumService->getFormData());
    }


    public function store(StoreAlbumRequest $request, AlbumService $albumService,): RedirectResponse
    {
        $album = $albumService->create(
            $request->validated(),
            $request->file('cover_path'),
        );


        return redirect()
            ->route("admin.albums.show", $album)
            ->with("success", "Альбом создан");
    }


    public function show(Album $album, AlbumService $albumService): View
    {
        $album = $albumService->getAlbumDetails($album);
        return view("admin.albums.show", compact("album"));
    }


    public function edit(Album $album, AlbumService $albumService): View
    {
        return view('admin.albums.edit', [
                'album' => $album,
                ...$albumService->getFormData(),
        ]);
    }


    public function update(UpdateAlbumRequest $request, Album $album, AlbumService $albumService,): RedirectResponse
    {
        $albumService->update(
            $album,
            $request->validated(),
            $request->file('cover_path'),
        );

        return redirect()
            ->route("admin.albums.show", $album)
            ->with("success", "Альбом обновлен!");
    }


    public function destroy(Album $album, AlbumService $albumService,): RedirectResponse
    {
        $albumService->delete($album);

        return redirect()
            ->route("admin.albums.index")
            ->with("success", "Альбом удален!");
    }
}
