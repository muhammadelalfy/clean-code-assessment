<?php

namespace App\Services;

use App\Contracts\BalanceRepositoryInterface;
use App\Contracts\CommissionCalculatorInterface;
use App\Contracts\VoucherServiceInterface;
use App\Http\Resources\BalanceDetailResource;
use App\Http\Resources\BalanceResource;
use App\Models\Balance;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class BalanceService
{
    public function __construct(
        private BalanceRepositoryInterface $balanceRepository,
        private CommissionCalculatorInterface $commissionCalculator,
        private VoucherServiceInterface $voucherService
    ) {}

    public function calculateOperationDetails(Balance $balance): array
    {
        $member = $balance->member;
        $baseAmount = (float) $balance->amount;

        $commissionData = $this->commissionCalculator->calculate($baseAmount, $member);

        $discount = 0;
        $voucherCode = null;

        // Check for voucher only on deposit operations
        if ($balance->isDeposit() && $balance->project_id) {
            $voucherData = $this->voucherService->getDiscountForProject(
                $member->id,
                $balance->project_id,
                $baseAmount
            );
            $discount = $voucherData['discount'];
            $voucherCode = $voucherData['code'];
        }

        // Calculate total based on operation type
        if ($balance->isDeposit()) {
            // Deposit: Base + Commission + Tax - Discount
            $totalAmount = $baseAmount + $commissionData['commission'] + $commissionData['tax'] - $discount;
        } else {
            // Withdrawal: Base - Commission - Tax
            $totalAmount = $baseAmount - $commissionData['commission'] - $commissionData['tax'];
        }

        return array_merge(
            ['baseAmount' => round($baseAmount, 2)],
            $commissionData,
            [
                'discount' => round($discount, 2),
                'voucherCode' => $voucherCode,
                'totalAmount' => round($totalAmount, 2),
            ]
        );
    }

    public function getOperationsList(int $perPage = 10, ?int $memberId = null, ?string $memberType = null): AnonymousResourceCollection
    {
        $operations = $this->balanceRepository->paginate($perPage, $memberId, $memberType);

        return BalanceResource::collection($operations);
    }

    public function getTotalBalance(?int $memberId = null, ?string $memberType = null): float
    {
        if (!$memberId) {
            return 0.00;
        }

        // For freelancers, use their balance from members table (calculated from completed projects)
        if ($memberType === 'freelancer') {
            $member = \App\Models\Member::find($memberId);
            return $member ? (float) $member->balance : 0.00;
        }

        // Get all completed operations for clients
        $operations = Balance::query()
            ->where('member_id', $memberId)
            ->completed()
            ->get();

        if ($operations->isEmpty()) {
            return 0.00;
        }

        // Calculate total including commission and tax for each operation
        $total = $operations->sum(function ($balance) {
            $details = $this->calculateOperationDetails($balance);
            
            // For deposits: add total amount (base + commission + tax - discount)
            // For withdrawals: subtract total amount (base - commission - tax)
            return $balance->isDeposit() 
                ? $details['totalAmount'] 
                : -$details['totalAmount'];
        });

        return round($total, 2);
    }

    public function getOperationDetails(int $balanceId): ?BalanceDetailResource
    {
        $balance = $this->balanceRepository->findById($balanceId);

        if (! $balance) {
            return null;
        }

        return new BalanceDetailResource($balance);
    }
}
