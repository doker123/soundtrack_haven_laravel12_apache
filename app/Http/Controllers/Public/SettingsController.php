<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Http\Requests\Public\Settings\UpdateAvatarRequest;
use App\Http\Requests\Public\Settings\UpdateEmailRequest;
use App\Http\Requests\Public\Settings\UpdateNameRequest;
use App\Http\Requests\Public\Settings\UpdatePasswordRequest;
use App\Service\Public\SettingsService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingsController extends Controller
{
    public function edit(Request $request, SettingsService $settingsService): View
    {
        $user = $settingsService->getUserForEdit($request->user());

        return view('public.settings.edit', compact('user'));
    }

    public function updateName(UpdateNameRequest $request, SettingsService $settingsService): RedirectResponse
    {
        $settingsService->updateName($request->user(), $request->validated('name'));

        return back()->with('name_success', 'Имя успешно обновлено!');
    }

    public function updateEmail(UpdateEmailRequest $request, SettingsService $settingsService): RedirectResponse
    {
        $settingsService->updateEmail($request->user(), $request->validated('email'));

        return back()->with('email_success', 'Email успешно обновлен!');
    }

    public function updateAvatar(UpdateAvatarRequest $request, SettingsService $settingsService): RedirectResponse
    {
        $settingsService->updateAvatar($request->user(), $request->file('avatar'));

        return back()->with('avatar_success', 'Аватар успешно обновлен!');
    }

    public function deleteAvatar(Request $request, SettingsService $settingsService): RedirectResponse
    {
        $settingsService->deleteAvatar($request->user());

        return back()->with('avatar_success', 'Аватар удален.');
    }

    public function updatePassword(UpdatePasswordRequest $request, SettingsService $settingsService): RedirectResponse
    {
        $settingsService->updatePassword($request->user(), $request->validated('password'));
        return back()->with('password_success', 'Пароль успешно изменен!');
    }
}
