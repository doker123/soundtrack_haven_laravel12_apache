<?php

namespace App\Service\Admin;

use App\Models\Album;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class AlbumService
{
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
