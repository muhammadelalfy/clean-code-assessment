<?php

namespace App\Contracts;

use App\Models\Balance;
use App\Models\Member;
use App\Models\Project;
use App\Models\Transaction;

interface DepositRepositoryInterface
{
    public function createDeposit(array $data): Balance;

    public function hasDepositForProject(int $projectId): bool;

    public function getClientProjects(Member $client);

    public function findProjectForClient(int $projectId, int $clientId): ?Project;

    public function createTransaction(array $data): Transaction;

    public function refreshBalanceWithRelations(Balance $balance): Balance;
}
