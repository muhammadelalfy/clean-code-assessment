<?php

namespace App\Http\Resources;

use App\Services\BalanceService;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BalanceResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $details = app(BalanceService::class)->calculateOperationDetails($this->resource);
        $transaction = $this->project?->transaction;
        
        // Check for invoice - either from transaction (deposits) or directly from balance (withdrawals)
        $invoice = $transaction?->invoice ?? $this->invoice;

        return [
            'id' => $this->id,
            'processType' => $this->process->value,
            'processAmount' => $details['baseAmount'],
            'totalAmount' => $details['totalAmount'],
            'processStatus' => $this->action->value,
            'processCreated' => $this->created->format('Y-m-d H:i:s'),
            'memberName' => $this->member->name,
            'memberType' => $this->member->type->value,
            'invoiceNumber' => $invoice?->invoice,
        ];
    }
}
