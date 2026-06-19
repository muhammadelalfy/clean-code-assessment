<?php

namespace App\Services;

use App\Contracts\VoucherRepositoryInterface;
use App\Contracts\VoucherServiceInterface;
use App\Models\VoucherRedeem;
use Illuminate\Support\Facades\Log;
use Throwable;

class VoucherService implements VoucherServiceInterface
{
    public function __construct(
        private VoucherRepositoryInterface $voucherRepository
    ) {}

    public function getDiscountForProject(int $memberId, int $projectId, float $amount): array
    {
        try {
            $voucherRedeem = $this->voucherRepository->findVoucherRedeemForProject($memberId, $projectId);

            if (! $voucherRedeem || ! $voucherRedeem->voucher || ! $voucherRedeem->voucher->is_active) {
                return ['discount' => 0, 'code' => null];
            }

            $voucher = $voucherRedeem->voucher;
            $discount = $voucher->calculateDiscount($amount);

            return [
                'discount' => $discount,
                'code' => $voucher->code,
            ];
        } catch (Throwable $e) {
            Log::error('Failed to get discount for project', [
                'member_id' => $memberId,
                'project_id' => $projectId,
                'amount' => $amount,
                'error' => $e->getMessage(),
            ]);
            // Return no discount on error to allow transaction to continue
            return ['discount' => 0, 'code' => null];
        }
    }

    public function applyVoucherToProject(int $memberId, int $projectId, string $voucherCode): void
    {
        try {
            $voucher = $this->voucherRepository->findActiveVoucherByCode($voucherCode);

            if (! $voucher) {
                Log::warning('Voucher not found or inactive', [
                    'voucher_code' => $voucherCode,
                    'member_id' => $memberId,
                    'project_id' => $projectId,
                ]);
                return;
            }

            $this->createOrUpdateVoucherRedeem($voucher->id, $memberId, $projectId);
            $this->voucherRepository->incrementVoucherUsedCount($voucher);
        } catch (Throwable $e) {
            Log::error('Failed to apply voucher to project', [
                'voucher_code' => $voucherCode,
                'member_id' => $memberId,
                'project_id' => $projectId,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            throw new \RuntimeException('Failed to apply voucher. Please try again.', 0, $e);
        }
    }

    private function createOrUpdateVoucherRedeem(int $voucherId, int $memberId, int $projectId): void
    {
        $voucherRedeem = $this->voucherRepository->findVoucherRedeemByVoucherAndMember($voucherId, $memberId);

        if (! $voucherRedeem) {
            $this->voucherRepository->createVoucherRedeem([
                'voucher_id' => $voucherId,
                'member_id' => $memberId,
                'redeem' => true,
                'projects' => (string) $projectId,
            ]);

            return;
        }

        $this->addProjectToVoucherRedeem($voucherRedeem, $projectId);
    }

    private function addProjectToVoucherRedeem(VoucherRedeem $voucherRedeem, int $projectId): void
    {
        $projects = $voucherRedeem->getProjectsArray();

        if (in_array($projectId, $projects)) {
            return;
        }

        $projects[] = $projectId;
        $this->voucherRepository->updateVoucherRedeem($voucherRedeem, [
            'projects' => implode(',', $projects),
            'redeem' => true,
        ]);
    }
}
