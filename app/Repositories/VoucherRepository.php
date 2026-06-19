<?php

namespace App\Repositories;

use App\Contracts\VoucherRepositoryInterface;
use App\Models\Voucher;
use App\Models\VoucherRedeem;

class VoucherRepository implements VoucherRepositoryInterface
{
    public function findVoucherRedeemForProject(int $memberId, int $projectId): ?VoucherRedeem
    {
        return VoucherRedeem::query()
            ->where('member_id', $memberId)
            ->where('redeem', true)
            ->whereNotNull('projects')
            ->with('voucher:id,code,type,value,is_active')
            ->get()
            ->first(function ($redeem) use ($projectId) {
                return $redeem->hasProject($projectId);
            });
    }

    public function findActiveVoucherByCode(string $code): ?Voucher
    {
        return Voucher::query()
            ->where('code', $code)
            ->where('is_active', true)
            ->first();
    }

    public function findVoucherRedeemByVoucherAndMember(int $voucherId, int $memberId): ?VoucherRedeem
    {
        return VoucherRedeem::query()
            ->where('voucher_id', $voucherId)
            ->where('member_id', $memberId)
            ->first();
    }

    public function createVoucherRedeem(array $data): VoucherRedeem
    {
        return VoucherRedeem::create([
            'voucher_id' => $data['voucher_id'],
            'member_id' => $data['member_id'],
            'redeem' => $data['redeem'],
            'projects' => $data['projects'],
        ]);
    }

    public function updateVoucherRedeem(VoucherRedeem $voucherRedeem, array $data): bool
    {
        return $voucherRedeem->update($data);
    }

    public function incrementVoucherUsedCount(Voucher $voucher): void
    {
        $voucher->increment('used_count');
    }

    public function findVoucherByCode(string $code): ?Voucher
    {
        return Voucher::query()
            ->where('code', $code)
            ->first();
    }
}
