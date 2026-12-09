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
    public function index(Request $request): View
    {
        $status = $request->input('status', 'pending');

        $query = BanAppeal::with(['user.avatar', 'ban.bannedBy', 'reviewedBy']);

        if ($status && in_array($status, ['pending', 'approved', 'rejected'])) {
            $query->where('status', $status);
        }

        $appeals = $query->latest()->paginate(15)->withQueryString();

        $counts = [
            'all' => BanAppeal::count(),
            'pending' => BanAppeal::where('status', 'pending')->count(),
            'approved' => BanAppeal::where('status', 'approved')->count(),
            'rejected' => BanAppeal::where('status', 'rejected')->count(),
        ];

        return view('admin.appeals.index', compact('appeals', 'status', 'counts'));
    }

    public function approve(ReviewBanAppealRequest $request, BanAppeal $appeal, BanAppealService $appealService,)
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

    public function reject(ReviewBanAppealRequest $request, BanAppeal $appeal, BanAppealService $appealService,)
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
