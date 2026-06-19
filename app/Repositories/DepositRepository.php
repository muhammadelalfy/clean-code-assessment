<?php

namespace App\Repositories;

use App\Contracts\DepositRepositoryInterface;
use App\Enums\OperationStatus;
use App\Enums\OperationType;
use App\Models\Balance;
use App\Models\Member;
use App\Models\Project;
use App\Models\Transaction;

class DepositRepository implements DepositRepositoryInterface
{
    public function createDeposit(array $data): Balance
    {
        $balance = Balance::create([
            'process' => OperationType::DEPOSIT,
            'member_id' => $data['member_id'],
            'amount' => $data['amount'],
            'project_id' => $data['project_id'],
            'action' => OperationStatus::COMPLETED,
            'created' => now(),
        ]);

        // Add deposit amount to member balance
        \App\Models\Member::where('id', $data['member_id'])
            ->increment('balance', $data['amount']);

        return $balance;
    }

    public function hasDepositForProject(int $projectId): bool
    {
        return Balance::query()
            ->where('project_id', $projectId)
            ->where('process', OperationType::DEPOSIT)
            ->exists();
    }

    public function getClientProjects(Member $client)
    {
        return $client->projects()->get(['id', 'title']);
    }

    public function findProjectForClient(int $projectId, int $clientId): ?Project
    {
        return Project::query()
            ->where('id', $projectId)
            ->where('client_id', $clientId)
            ->lockForUpdate()
            ->first();
    }

    public function createTransaction(array $data): Transaction
    {
        return Transaction::create([
            'transaction' => $data['transaction'],
            'project_id' => $data['project_id'],
            'client_id' => $data['client_id'],
            'amount' => $data['amount'],
            'data' => $data['data'],
        ]);
    }

    public function refreshBalanceWithRelations(Balance $balance): Balance
    {
        return $balance->fresh([
            'member:id,name,email,type',
            'project:id,title,client_id,freelancer_id',
            'project.transaction:id,transaction,project_id,client_id,amount',
            'project.transaction.invoice:id,transaction_id,invoice',
        ]);
    }
}
