<?php

namespace App\Services;

use App\Contracts\AuthServiceInterface;
use App\Models\Member;

class AuthService implements AuthServiceInterface
{
    public function getCurrentUser(): ?Member
    {
        if (auth()->guard('client')->check()) {
            return auth()->guard('client')->user();
        }

        if (auth()->guard('freelancer')->check()) {
            return auth()->guard('freelancer')->user();
        }

        return null;
    }

    public function getCurrentGuardName(): ?string
    {
        if (auth()->guard('client')->check()) {
            return 'client';
        }

        if (auth()->guard('freelancer')->check()) {
            return 'freelancer';
        }

        return null;
    }

    public function getDashboardRoute(): string
    {
        return auth()->guard('client')->check()
            ? 'client.dashboard'
            : 'freelancer.dashboard';
    }
}
