<?php

namespace App\Service\Admin;

use App\Models\Album;
use App\Models\Status;
use App\Models\Author;
use Illuminate\Http\UploadedFile;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Storage;

class AlbumService
{
    public function getPaginatedAlbum(int $perPage = 12):LengthAwarePaginator
    {
        return Album::with(["author", "status", "tracks"])
            ->latest()
            ->paginate(12);
    }

    public function getFormData(): array
    {
        return [
            'authors' => Author::orderBy('name')->get(),
            'statuses' => Status::all(),
        ];
    }
    public function getAlbumDetails(Album $album): Album
    {
        return $album->load(['author', 'status', 'tracks']);
    }

    public function create(array $data, ?UploadedFile $cover = null,): Album {
            if ($cover) {
                $data['cover_path'] = $cover->store(
                    'covers/albums',
                    'public',
                );
            }
            return Album::create($data);
        }

        public function update(Album $album, array $data, ?UploadedFile $cover = null,): Album {
            if ($cover) {
                $oldCover = $album->cover_path;

                $data['cover_path'] = $cover->store(
                    'covers/albums',
                    'public',
                );

                if ($oldCover && Storage::disk('public')->exists($oldCover)) {
                    Storage::disk('public')->delete($oldCover);
                }
            } else {
                unset($data['cover_path']);
            }

            $album->update($data);

            return $album;
        }

        public function delete(Album $album): void
        {
            if ($album->cover_path && Storage::disk('public')->exists($album->cover_path)
            ) {
                Storage::disk('public')->delete($album->cover_path);
            }
            $album->delete();
        }
}
