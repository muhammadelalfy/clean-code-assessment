<?php

namespace App\Contracts;

use App\Models\Voucher;
use App\Models\VoucherRedeem;

interface VoucherRepositoryInterface
{
    public function findVoucherRedeemForProject(int $memberId, int $projectId): ?VoucherRedeem;

    public function findActiveVoucherByCode(string $code): ?Voucher;

    public function findVoucherRedeemByVoucherAndMember(int $voucherId, int $memberId): ?VoucherRedeem;

    public function createVoucherRedeem(array $data): VoucherRedeem;

    public function updateVoucherRedeem(VoucherRedeem $voucherRedeem, array $data): bool;

    public function incrementVoucherUsedCount(Voucher $voucher): void;

    public function findVoucherByCode(string $code): ?Voucher;
}
