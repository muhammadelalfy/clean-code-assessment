<?php

namespace App\Contracts;

interface VoucherServiceInterface
{
    public function getDiscountForProject(int $memberId, int $projectId, float $amount): array;

    public function applyVoucherToProject(int $memberId, int $projectId, string $voucherCode): void;
}
