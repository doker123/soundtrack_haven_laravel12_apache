<?php

namespace App\Service\Admin;

use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class UserSearchService
{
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
}
