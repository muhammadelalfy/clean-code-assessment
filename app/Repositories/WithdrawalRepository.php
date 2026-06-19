<?php

namespace App\Repositories;

use App\Contracts\WithdrawalRepositoryInterface;
use App\Enums\OperationStatus;
use App\Enums\OperationType;
use App\Models\Balance;
use App\Models\Project;

class WithdrawalRepository implements WithdrawalRepositoryInterface
{
    public function createWithdrawal(array $data): Balance
    {
        $balance = Balance::create([
            'process' => OperationType::WITHDRAWAL,
            'member_id' => $data['member_id'],
            'amount' => $data['amount'],
            'project_id' => $data['project_id'],
            'action' => OperationStatus::COMPLETED,
            'created' => now(),
        ]);

        // Subtract withdrawal amount from member balance (amount is negative)
        \App\Models\Member::where('id', $data['member_id'])
            ->decrement('balance', abs($data['amount']));

        return $balance;
    }

    public function getUserProjects(int $memberId)
    {
        // Get member type to determine logic
        $member = \App\Models\Member::find($memberId);
        
        if (!$member) {
            return collect();
        }
        
        // For CLIENTS: Projects they own (client_id) that have completed deposits
        if ($member->type->value === 'Client') {
            return Project::query()
                ->where('client_id', $memberId)
                ->whereHas('balanceOperations', function ($q) use ($memberId) {
                    $q->where('member_id', $memberId)
                      ->deposit()
                      ->completed();
                })
                ->select('id', 'title')
                ->get();
        }
        
        // For FREELANCERS: Projects assigned to them (freelancer_id) with completed status only
        return Project::query()
            ->where('freelancer_id', $memberId)
            ->where('status', 'completed')
            ->select('id', 'title')
            ->get();
    }
}
