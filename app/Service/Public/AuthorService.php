<?php

namespace App\Service\Public;

use App\Models\Author;
class AuthorService
{
    public function getAuthorDetails(Author $author): Author
    {
        return $author->load([
            'albums' => fn ($q) => $q->latest(),
            'tracks.album',
        ]);
    }
}
