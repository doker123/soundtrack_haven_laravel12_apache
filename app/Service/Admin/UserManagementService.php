<?php

namespace App\Service\Admin;

use App\Models\User;
use App\Models\Role;

class UserManagementService
{
    public function getUserDetails(User $user): array
    {
        $user->load([
            'role',
            'avatar',
            'bans.bannedBy',
            'favoriteTracks.author',
            'listeningHistory.track.author',
        ]);

        return [
            'user' => $user,
            'roles' => Role::all(),
            'activeBan' => $user->activeBan(),
        ];
    }

    public function updateRole(User $user, User $admin, int $roleId, ): ?string
    {
        if (
            $user->is($admin) &&
            $user->hasRole('admin') &&
            $roleId !== $user->role_id
        ) {
            return 'Вы не можете изменить роль собственного аккаунта.';
        }

        $user->update([
            'role_id' => $roleId,
        ]);

        return null;
    }

    public function delete( User $user, User $admin,): ?string
    {
        if ($user->is($admin)) {
            return 'Нельзя удалить самого себя.';
        }

        $user->delete();

        return null;
    }

    public function ban(User $user, User $admin, array $data,): ?string
    {
        if ($user->is($admin)) {
            return 'Нельзя заблокировать самого себя.';
        }

        if ($user->hasRole('admin')) {
            return 'Нельзя заблокировать администратора.';
        }

        if ($user->isBanned()) {
            return 'Пользователь уже заблокирован.';
        }

        $user->bans()->create([
            'banned_by_id' => $admin->id,
            'reason' => $data['reason'],
            'expires_at' => $data['expires_at'] ?? null,
        ]);

        return null;
    }

    public function unban(User $user): ?string
    {
        $activeBan = $user->activeBan();

        if (!$activeBan) {
            return 'У пользователя нет активной блокировки.';
        }

        $activeBan->update([
            'expires_at' => now(),
        ]);

        return null;
    }
}
