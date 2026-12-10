<?php

namespace App\Service\Admin;

use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use App\Models\Role;
class UserSearchService
{
    public function getRoles(): Collection
    {
        return Role::all();
    }

    public function search(array $filters): LengthAwarePaginator
    {
        $query = User::with([
            'role',
            'avatar',
            'bans' => fn ($query) => $query->active(),
        ]);

        $search = trim((string) ($filters['search'] ?? ''));

        if ($search !== '') {
            $query->where(function ($query) use ($search) {
                $query
                    ->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if (!empty($filters['role_id'])) {
            $query->where('role_id', (int) $filters['role_id']);
        }

        return $query
            ->latest()
            ->paginate(15)
            ->withQueryString();
    }
    public function getActiveBans(LengthAwarePaginator $users): array
    {
        $activeBans = [];

        foreach ($users as $user) {
            $activeBans[$user->id] = $user->bans->first();
        }

        return $activeBans;
    }
}
