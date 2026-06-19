<?php

namespace App\Observers;

use App\Models\Invoice;
use App\Models\Transaction;

class TransactionObserver
{
    public function created(Transaction $transaction): void
    {
        // Generate invoice number: INV-YYYYMMDD-{transaction_id}
        $invoiceNumber = 'INV-' . now()->format('Ymd') . '-' . str_pad($transaction->id, 6, '0', STR_PAD_LEFT);

        Invoice::create([
            'member_id' => $transaction->client_id,
            'transaction_id' => $transaction->id,
            'invoice' => $invoiceNumber,
        ]);
    }
}
