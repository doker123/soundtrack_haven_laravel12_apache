<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ReviewBanAppealRequest;
use App\Models\BanAppeal;
use App\Service\Admin\BanAppealService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BanAppealController extends Controller
{
    public function index(Request $request, BanAppealService $appealService): View
    {
        $status = $request->input('status', 'pending');

        if (! in_array($status, ['pending', 'approved', 'rejected', 'all'], true)) {
                $status = 'pending';
        }

        $appeals = $appealService->getPaginatedAppeals($status);
        $counts = $appealService->getStatusCounts();

        return view('admin.appeals.index', [
            'appeals' => $appeals,
            'status' => $status,
            'counts' => $counts,
        ]);
    }

    public function approve(ReviewBanAppealRequest $request, BanAppeal $appeal, BanAppealService $appealService): RedirectResponse
    {
        $error = $appealService->approve(
                $appeal,
                $request->user(),
                $request->validated('admin_comment'),
            );

            if ($error) {
                return back()->with('error', $error);
            }

        return back()->with('success', "Пользователь {$appeal->user->name} успешно разбанен.");
    }

    public function reject(ReviewBanAppealRequest $request, BanAppeal $appeal, BanAppealService $appealService,): RedirectResponse
    {
        $error = $appealService->reject(
            $appeal,
            $request->user(),
            $request->validated('admin_comment'),
        );

        if ($error) {
            return back()->with('error', $error);
        }

        return back()->with('success', "Апелляция пользователя {$appeal->user->name} отклонена.");
    }
}
