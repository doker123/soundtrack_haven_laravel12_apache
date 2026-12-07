<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Album;
use App\Models\Status;
use App\Models\Author;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use App\Http\Requests\Admin\StoreAlbumRequest;
use App\Http\Requests\Admin\UpdateAlbumRequest;

class AlbumController extends Controller
{
    
    public function index(): View
    {
        $album = Album::with(["author", "status", "tracks"])
            ->latest()
            ->paginate(12);

        return view("admin.albums.index", compact("album"));
    }

    
    public function create(): View
    {
        $authors = Author::all();
        $statuses = Status::all();
        return view("admin.albums.create", compact("authors", "statuses"));
    }

    
    public function store(StoreAlbumRequest $request): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile("cover_path")) {
            $data["cover_path"] = $request
                ->file("cover_path")
                ->store("covers/albums", "public");
        }

        $album = Album::create($data);

        return redirect()
            ->route("admin.albums.show", $album)
            ->with("success", "Альбом создан");
    }

    
    public function show(Album $album): View
    {
        $album->load(["author", "status", "tracks"]);
        return view("admin.albums.show", compact("album"));
    }

    
    public function edit(Album $album): View
    {
        $authors = Author::all();
        $statuses = Status::all();
        return view(
            "admin.albums.edit",
            compact("album", "authors", "statuses"),
        );
    }

    
    public function update(
        UpdateAlbumRequest $request,
        Album $album,
    ): RedirectResponse {
        $data = $request->validated();
        if ($request->hasFile("cover_path")) {
            if (
                $album->cover_path &&
                Storage::disk("public")->exists($album->cover_path)
            ) {
                Storage::disk("public")->delete($album->cover_path);
            }

            $data["cover_path"] = $request
                ->file("cover_path")
                ->store("covers/albums", "public");
        } else {
            unset($data["cover_path"]);
        }

        $album->update($data);

        return redirect()
            ->route("admin.albums.show", $album)
            ->with("success", "Альбом обновлен!");
    }

    
    public function destroy(Album $album): RedirectResponse
    {
        if (
            $album->cover_path &&
            Storage::disk("public")->exists($album->cover_path)
        ) {
            Storage::disk("public")->delete($album->cover_path);
        }

        $album->delete();

        return redirect()
            ->route("admin.albums.index")
            ->with("success", "Альбом удален!");
    }
}
