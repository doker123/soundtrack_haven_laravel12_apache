<?php

namespace App\Service\Public;

use App\Models\Album;

class AlbumService
{
    public function getPublishedAlbum(Album $album): Album
    {
        abort_if($album->status?->name !== 'published', 404);

        return $album->load([
            'author',
            'tracks' => fn($q) => $q->orderBy('created_at', 'asc'),
        ]);
    }
}
