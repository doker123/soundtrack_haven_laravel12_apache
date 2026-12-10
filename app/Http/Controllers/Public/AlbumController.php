<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Album;
use App\Service\Public\AlbumService;
use Illuminate\View\View;

class AlbumController extends Controller
{
    public function show(Album $album, AlbumService $albumService): View
    {
        $album = $albumService->getPublishedAlbum($album);

        return view('public.albums.show', compact('album'));
    }
}
