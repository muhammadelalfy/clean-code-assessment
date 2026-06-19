<?php

namespace App\Http\Resources;

use App\Services\BalanceService;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BalanceDetailResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $details = app(BalanceService::class)->calculateOperationDetails($this->resource);
        $transaction = $this->project?->transaction;
        
        // Check for invoice - either from transaction (deposits) or directly from balance (withdrawals)
        $invoice = $transaction?->invoice ?? $this->invoice;

        return [
            'processType' => $this->process->value,
            'processStatus' => $this->action->value,
            'transactionRef' => $transaction?->transaction,
            'invoiceNumber' => $invoice?->invoice,
            'member' => [
                'name' => $this->member->name,
            ],
            'project' => $this->project ? [
                'id' => $this->project->id,
            ] : null,
            'amounts' => [
                'base' => $details['baseAmount'],
                'commission' => $details['commission'],
                'commissionRate' => $details['commission_rate'],
                'tax' => $details['tax'],
                'taxRate' => $details['tax_rate'],
                'discount' => $details['discount'],
                'voucherCode' => $details['voucherCode'],
                'total' => $details['totalAmount'],
            ],
            'invoice' => $invoice ? [
                'id' => $invoice->id,
                'invoiceNumber' => $invoice->invoice,
                'memberId' => $invoice->member_id,
                'transactionId' => $invoice->transaction_id,
                'balanceId' => $invoice->balance_id,
                'createdAt' => $invoice->created_at?->format('Y-m-d H:i:s'),
            ] : null,
        ];
    }
}
