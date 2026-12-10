<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Http\Requests\Public\StoreBanAppealRequest;
use DomainException;
use Illuminate\Http\Request;
use App\Service\Public\BanService;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;


class BanController extends Controller
{
    public function show(Request $request, BanService $banService): View|RedirectResponse
    {
        $user = $request->user();

        if (!$user || !$user->isBanned()) {
            return redirect()->route('home');
        }

        return view('public.banned', $banService->getBanDetails($user));
    }

    public function appeal(
        StoreBanAppealRequest $request,
        BanService $banService
    ): RedirectResponse {
        $user = $request->user();

        if (!$user || !$user->isBanned()) {
            return redirect()->route('home');
        }

        try {
            $banService->submitAppeal($user, $request->validated('reason'));
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with(
            'status',
            'Ваше заявление на обжалование успешно отправлено и принято на рассмотрение администрацией.'
        );
    }
}
