<?php

namespace App\Repositories;

use App\Contracts\BalanceRepositoryInterface;
use App\Models\Balance;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class BalanceRepository implements BalanceRepositoryInterface
{
    public function paginate(int $perPage = 10, ?int $memberId = null, ?string $memberType = null): LengthAwarePaginator
    {
        $query = Balance::query()
            ->with([
                'member:id,name,email,type',
                'project:id,title,client_id,freelancer_id',
                'project.transaction:id,transaction,project_id,amount',
                'project.transaction.invoice:id,transaction_id,invoice',
                'invoice:id,balance_id,invoice',
            ]);

        if ($memberId) {
            // For both clients and freelancers, show their balance operations
            $query->where('member_id', $memberId);
        }

        return $query->orderBy('created', 'desc')->paginate($perPage);
    }

    public function findById(int $id): ?Balance
    {
        return Balance::query()
            ->with([
                'member:id,name,email,type',
                'project:id,title,client_id,freelancer_id',
                'project.transaction:id,transaction,project_id,amount',
                'project.transaction.invoice:id,transaction_id,invoice',
                'invoice:id,balance_id,invoice',
            ])
            ->find($id);
    }

    public function getCompletedDeposits(): Builder
    {
        return Balance::query()
            ->deposit()
            ->completed()
            ->with([
                'member:id,name,type',
                'project:id,title',
            ]);
    }

    public function getCompletedWithdrawals(): Builder
    {
        return Balance::query()
            ->withdrawal()
            ->completed()
            ->with([
                'member:id,name,type',
                'project:id,title',
            ]);
    }

    public function getCompletedDepositsByMember(?int $memberId = null): Collection
    {
        $query = $this->getCompletedDeposits();

        if ($memberId) {
            $query->where('member_id', $memberId);
        }

        return $query->get();
    }

    public function getCompletedWithdrawalsByMember(?int $memberId = null): Collection
    {
        $query = $this->getCompletedWithdrawals();

        if ($memberId) {
            $query->where('member_id', $memberId);
        }

        return $query->get();
    }
}
