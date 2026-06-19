<?php

namespace App\Contracts;

use App\Models\Balance;

interface WithdrawalRepositoryInterface
{
    public function createWithdrawal(array $data): Balance;

    public function getUserProjects(int $memberId);
}
