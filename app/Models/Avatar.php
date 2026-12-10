<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Avatar extends Model
{
    protected $fillable = [
        'original_name',
        'extension',
        'file_size',
        'disk',
        'path',
    ];
    protected $casts = [
        'file_size' => 'integer',
    ];

    public function users():HasMany
    {
        return $this->hasMany(User::class);
    }

    public function authors(): HasMany
    {
        return $this->hasMany(Author::class);
    }
    public function url(): string
    {
        $disk = $this->disk ?: 'public';

        if (
            $this->path &&
            Storage::disk($disk)->exists($this->path)
        ) {
            return Storage::disk($disk)->url($this->path);
        }

        return asset('images/default-avatar.svg');
    }
}
