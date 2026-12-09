<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\BanUserRequest;
use App\Http\Requests\Admin\UpdateUserRoleRequest;
use App\Models\Role;
use App\Models\User;
use App\Service\Admin\UserManagementService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use App\Http\Requests\Admin\UserIndexRequest;
use App\Service\Admin\UserSearchService;

class UserController extends Controller
{

    public function index(UserIndexRequest $request, UserSearchService $userSearchService,): View
    {
        $users = $userSearchService->search(
                $request->validated(),
        );

        $roles = Role::all();

        return view("admin.users.index", compact("users", "roles"));
    }

    public function show(User $user)
    {
        $user->load([
            "role",
            "avatar",
            "bans.bannedBy",
            "favoriteTracks.author",
            "listeningHistory.track.author",
        ]);
        $roles = Role::all();
        $activeBan = $user->activeBan();

        return view("admin.users.show", compact("user", "roles", "activeBan"));
    }

    public function update(UpdateUserRoleRequest $request, User $user, UserManagementService $userService,)
    {
        $error = $userService->updateRole(
            $user,
            $request->user(),
            (int) $request->validated('role_id'),
        );

        if ($error) {
            return back()->with('error', $error);
        }

        return back()->with(
            "success",
            "Роль пользователя {$user->name} обновлена.",
        );
    }


    public function destroy(Request $request, User $user, )
    {
        if ($user->is($request->user())) {
            return back()->with("error", "Нельзя удалить самого себя.");
        }

        $user->delete();

        return redirect()
            ->route("admin.users.index")
            ->with("success", "Пользователь удален.");
    }

    public function ban(BanUserRequest $request, User $user, UserManagementService $userService,)
    {
        $error = $userService->ban(
                $user,
                $request->user(),
                $request->validated(),
        );

        if ($error) {
                return back()->with('error', $error);
        }

        return back()->with("success", "Пользователь {$user->name} забанен.");
    }

    public function unban(Request $request, User $user, UserManagementService $userService,)
    {
        $error = $userService->unban($user);
        if ($error) {
                return back()->with('error', $error);
        }

        return back()->with("success", "Бан пользователя {$user->name} снят.");
    }
}
