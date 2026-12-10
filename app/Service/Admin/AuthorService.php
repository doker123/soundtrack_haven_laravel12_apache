<?php

namespace App\Service\Admin;

use App\Models\Author;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class AuthorService
{
    public function getPaginatedAuthors(int $perPage = 15):LengthAwarePaginator
    {
        return Author::withCount(["albums", "tracks"])
            ->latest()
            ->paginate($perPage);
    }

    public function getAuthorWithAlbums(Author $author): Author
    {
        return $author->load([
            'albums' => fn($q) => $q->with('status')->orderBy('position'),
        ]);
    }

    public function create(array $data, ?UploadedFile $image = null): Author
    {
        if ($image) {
            $data["image"] = $image->store("authors", "public");
        }

        return Author::create($data);
    }
    public function update(Author $author, array $data, ?UploadedFile $image = null): Author
    {
        if ($image) {
            $oldImage = $author->image;

            $data["image"] = $image->store("authors", "public");

            if ($oldImage && Storage::disk("public")->exists($oldImage)) {
                Storage::disk("public")->delete($oldImage);
            }
        } else {
            unset($data["image"]);
        }

        $author->update($data);

        return $author;
    }
    public function delete(Author $author): void
        {
            if ($author->image && Storage::disk('public')->exists($author->image))
            {
                Storage::disk('public')->delete($author->image);
            }
            $author->delete();
        }

}
