<?php

namespace App\Service\Public;

use App\Models\BanAppeal;
use App\Models\User;
use DomainException;

class BanService
{
    public function getBanDetails(User $user): array
    {
        $activeBan = $user->bans()->active()->latest()->first();

        $latestAppeal = $activeBan
            ? BanAppeal::where('ban_id', $activeBan->id)->latest()->first()
            : null;

        return [
            'user' => $user,
            'activeBan' => $activeBan,
            'latestAppeal' => $latestAppeal,
        ];
    }

    public function submitAppeal(User $user, string $reason): void
    {
        $activeBan = $user->bans()->active()->latest()->first();

        if (!$activeBan) {
            throw new DomainException('Активная блокировка не найдена.');
        }

        $hasPending = BanAppeal::where('ban_id', $activeBan->id)
            ->where('status', 'pending')
            ->exists();

        if ($hasPending) {
            throw new DomainException('Ваша предыдущая заявка ещё находится на рассмотрении администрации.');
        }

        BanAppeal::create([
            'user_id' => $user->id,
            'ban_id' => $activeBan->id,
            'reason' => $reason,
            'status' => 'pending',
        ]);
    }
}
