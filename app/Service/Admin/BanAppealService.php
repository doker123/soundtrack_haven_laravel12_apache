<?php

namespace App\Service\Admin;

use App\Models\BanAppeal;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class BanAppealService
{
    public function getPaginatedAppeals(?string $status = 'pending', int $perPage = 15): LengthAwarePaginator
    {
        $query = BanAppeal::query()
            ->with([
                'user.avatar',
                'ban.bannedBy',
                'reviewedBy',
            ])
            ->latest('created_at');

        if (
            $status !== null &&
            $status !== 'all' &&
            in_array($status, ['pending', 'approved', 'rejected'], true)
        ) {
            $query->where('status', $status);
        }

        return $query
            ->paginate($perPage)
            ->withQueryString();
    }

    public function getStatusCounts(): array
    {
        $counts = BanAppeal::select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status')
            ->toArray();

        $pending = $counts['pending'] ?? 0;
        $approved = $counts['approved'] ?? 0;
        $rejected = $counts['rejected'] ?? 0;

        return [
            'all' => $pending + $approved + $rejected,
            'pending' => $pending,
            'approved' => $approved,
            'rejected' => $rejected,
        ];
    }

    public function approve(BanAppeal $appeal, User $admin,?string $comment = null): ?string
    {
        if (! $appeal->isPending()) {
            return 'Эта апелляция уже была рассмотрена ранее.';
        }

        DB::transaction(function () use ($appeal, $admin, $comment): void {
            $ban = $appeal->ban;

            if ($ban && $ban->isActive()) {
                $ban->update([
                    'expires_at' => now(),
                ]);
            }

            $appeal->update([
                'status' => 'approved',
                'reviewed_by_id' => $admin->id,
                'admin_comment' => $comment ?: 'Апелляция одобрена. Бан снят.',
                'reviewed_at' => now(),
            ]);
        });

        return null;
    }

    public function reject(BanAppeal $appeal, User $admin, ?string $comment = null): ?string
    {
        if (! $appeal->isPending()) {
            return 'Эта апелляция уже была рассмотрена ранее.';
        }

        $appeal->update([
            'status' => 'rejected',
            'reviewed_by_id' => $admin->id,
            'admin_comment' => $comment ?: 'В разбане отказано.',
            'reviewed_at' => now(),
        ]);

        return null;
    }
}
