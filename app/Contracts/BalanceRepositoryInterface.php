<?php

namespace App\Contracts;

use App\Models\Balance;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

interface BalanceRepositoryInterface
{
    public function paginate(int $perPage = 10, ?int $memberId = null, ?string $memberType = null): LengthAwarePaginator;

    public function findById(int $id): ?Balance;

    public function getCompletedDeposits(): Builder;

    public function getCompletedWithdrawals(): Builder;

    public function getCompletedDepositsByMember(?int $memberId = null): Collection;

    public function getCompletedWithdrawalsByMember(?int $memberId = null): Collection;
}
