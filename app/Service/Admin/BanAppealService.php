<?php

namespace App\Service\Admin;

use App\Models\BanAppeal;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class BanAppealService
{
    public function approve(BanAppeal $appeal, User $admin, ?string $comment = null,): ?string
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
                'admin_comment' => $comment
                    ?: 'Апелляция одобрена. Бан снят.',
                'reviewed_at' => now(),
            ]);
        });
        return null;
    }

    public function reject(BanAppeal $appeal, User $admin, ?string $comment = null,): ?string
    {
        if (! $appeal->isPending()) {
            return 'Эта апелляция уже была рассмотрена ранее.';
        }

        $appeal->update([
            'status' => 'rejected',
            'reviewed_by_id' => $admin->id,
            'admin_comment' => $comment
                ?: 'В разбане отказано.',
            'reviewed_at' => now(),
        ]);
        return null;
    }
}
