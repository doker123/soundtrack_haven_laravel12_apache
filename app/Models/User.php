<?php

namespace App\Models;


use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;

class User extends Authenticatable
{
    
    use HasFactory, Notifiable;

    
    protected $fillable = [
        'name',
        'email',
        'password',
        'role_id',
        'avatar_id'
    ];

    
    protected $hidden = [
        'password',
        'remember_token',
    ];

    
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    
    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class);
    }
    
    public function avatar(): BelongsTo
    {
        return $this->belongsTo(Avatar::class);
    }
    
    public function bans(): HasMany
    {
        return $this->hasMany(Ban::class);
    }

    
    public function banAppeals(): HasMany
    {
        return $this->hasMany(BanAppeal::class);
    }

    
    public function hasRole(string $name): bool
    {
        return $this->role?->name === $name;
    }
    
    public function favoriteTracks(): BelongsToMany
    {
        return $this->belongsToMany(Track::class, 'favorites')
            ->withTimestamps()
            ->orderByPivot('created_at', 'desc');
    }
    
    public function listeningHistory(): HasMany
    {
        return $this->hasMany(ListeningHistory::class)->latest('played_at');
    }

    public function hasActiveBan(): bool
    {
        return $this->bans()->active()->exists();
    }

    public function isBanned(): bool
    {
        return $this->hasActiveBan();
    }

    public function activeBan(): ?Ban
    {
        return $this->bans()->active()->latest("id")->first();
    }

    public function playlists():HasMany
    {
        return $this->hasMany(Playlist::class)->latest();
    }
    public function getAvatar(): string
    {
        if (
            $this->avatar &&
            $this->avatar->path &&
            Storage::disk($this->avatar->disk ?? 'public')->exists($this->avatar->path)
        ) {
            return $this->avatar->url;
        }

        return asset('images/default-avatar.svg');
    }
}
