<?php

namespace App\Http\Controllers\Auth;

use App\Enums\MemberType;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    public function create(): View
    {
        return view('auth.login');
    }

    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        $userType = $request->input('user_type');
        
        if ($userType === 'client') {
            return redirect()->intended(route('client.dashboard'));
        }
        
        return redirect()->intended(route('freelancer.dashboard'));
    }

    public function destroy(Request $request): RedirectResponse
    {
        $guard = $this->getGuardFromSession($request);

        Auth::guard($guard)->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    protected function getGuardFromSession(Request $request): string
    {
        if (Auth::guard('client')->check()) {
            return 'client';
        }

        if (Auth::guard('freelancer')->check()) {
            return 'freelancer';
        }

        return 'web';
    }
}
