<?php

namespace App\Service\Public;

use App\Models\Avatar;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class SettingsService
{
    public function getUserForEdit(User $user): User
    {
        return $user->load('avatar');
    }

    public function updateName(User $user, string $name): void
    {
        $user->update([
            'name' => $name,
        ]);
    }

    public function updateEmail(User $user, string $newEmail): void
    {
        if ($user->email !== $newEmail) {
            $user->email_verified_at = null;
        }

        $user->email = $newEmail;
        $user->save();
    }

    public function updateAvatar(User $user, UploadedFile $file): void
    {
        $path = $file->store('avatars', 'public');

        $this->removeExistingAvatar($user);

        $avatar = Avatar::create([
            'original_name' => $file->getClientOriginalName(),
            'extension' => $file->getClientOriginalExtension(),
            'file_size' => $file->getSize(),
            'disk' => 'public',
            'path' => $path,
        ]);

        $user->avatar_id = $avatar->id;
        $user->save();
    }

    public function deleteAvatar(User $user): void
    {
        if ($user->avatar) {
            $this->removeExistingAvatar($user);
            $user->avatar_id = null;
            $user->save();
        }
    }

    public function updatePassword(User $user, string $newPassword): void
    {
        $user->update([
            'password' => Hash::make($newPassword),
        ]);
    }

    private function removeExistingAvatar(User $user): void
    {
        if (!$user->avatar) {
            return;
        }

        $disk = Storage::disk($user->avatar->disk);

        if ($disk->exists($user->avatar->path)) {
            $disk->delete($user->avatar->path);
        }

        $user->avatar->delete();
    }
}
