<?php

namespace App\Observers;

use App\Enums\MemberType;
use App\Models\Balance;
use App\Models\Invoice;

class BalanceObserver
{
    public function created(Balance $balance): void
    {
        // Create invoice only for freelancer withdrawals
        if ($balance->isWithdrawal() && $balance->member?->type === MemberType::FREELANCER) {
            $invoiceNumber = 'INV-' . now()->format('Ymd') . '-W' . str_pad($balance->id, 6, '0', STR_PAD_LEFT);

            Invoice::create([
                'member_id' => $balance->member_id,
                'transaction_id' => null, // Withdrawal doesn't have transaction
                'balance_id' => $balance->id,
                'invoice' => $invoiceNumber,
            ]);
        }
    }
}
