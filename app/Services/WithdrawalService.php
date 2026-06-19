<?php

namespace App\Services;

use App\Contracts\CommissionCalculatorInterface;
use App\Contracts\WithdrawalRepositoryInterface;
use App\Models\Balance;
use App\Models\Member;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Throwable;

class WithdrawalService
{
    public function __construct(
        private WithdrawalRepositoryInterface $withdrawalRepository,
        private CommissionCalculatorInterface $commissionCalculator
    ) {}

    public function createWithdrawal(array $data, Member $member): Balance
    {
        try {
            return DB::transaction(function () use ($data, $member) {
                // Verify member has sufficient balance
                if ($member->balance < $data['amount']) {
                    throw new \DomainException('Insufficient balance for withdrawal.');
                }

                return $this->withdrawalRepository->createWithdrawal([
                    'member_id' => $member->id,
                    'amount' => $data['amount'],
                    'project_id' => $data['project_id'],
                ]);
            });
        } catch (\DomainException $e) {
            // Log business logic errors
            Log::warning('Withdrawal validation failed', [
                'member_id' => $member->id,
                'data' => $data,
                'error' => $e->getMessage(),
            ]);
            throw $e;
        } catch (Throwable $e) {
            // Log unexpected errors
            Log::error('Withdrawal transaction failed', [
                'member_id' => $member->id,
                'data' => $data,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            throw new \RuntimeException('Failed to process withdrawal. Please try again later.', 0, $e);
        }
    }

    public function calculateWithdrawalDetails(float $amount, Member $member): array
    {
        $commissionData = $this->commissionCalculator->calculate($amount, $member);
        $finalAmount = $amount - $commissionData['commission'] - $commissionData['tax'];

        return array_merge(
            ['base_amount' => round($amount, 2)],
            $commissionData,
            ['final_amount' => round($finalAmount, 2)]
        );
    }

    public function getUserProjects(Member $member)
    {
        return $this->withdrawalRepository->getUserProjects($member->id);
    }
}
