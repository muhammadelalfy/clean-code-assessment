<?php

namespace App\Contracts;

use App\Models\Member;

interface AuthServiceInterface
{
    public function getCurrentUser(): ?Member;

    public function getCurrentGuardName(): ?string;

    public function getDashboardRoute(): string;
}
