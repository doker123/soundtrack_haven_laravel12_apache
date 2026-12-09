<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Service\Auth\LoginService;
use App\Service\Auth\RegisterService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use App\Service\Auth\LogoutService;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(LoginService $loginService, LoginRequest $request): RedirectResponse
    {
        
        $loginService->attemptLogin(
            $request->validated()
        );

        if (auth()->user()->hasRole('admin')) {
            return redirect()->intended(route('admin.dashboard'));
        }

        return redirect()->intended(route('home'));
    }

    public function showRegister(): View
    {
        return view('auth.register');
    }

    public function register(RegisterRequest $request, RegisterService $registerService,): RedirectResponse {
        $registerService->attemptRegistration($request->validated());
        return redirect()->route('home');
    }

    public function logout(LogoutService $logoutService, Request $request): RedirectResponse
    {
        $logoutService->logout($request);
        return redirect('/');
    }
}
