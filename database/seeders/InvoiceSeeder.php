<?php

namespace Database\Seeders;

use App\Models\Balance;
use App\Models\Invoice;
use App\Models\Transaction;
use Illuminate\Database\Seeder;

class InvoiceSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();
        $datePrefix = $now->format('Ymd');

        // Invoices for deposits via transactions
        $transactionInvoices = Transaction::query()
            ->whereDoesntHave('invoice')
            ->with('project:id,client_id')
            ->get(['id', 'project_id'])
            ->map(fn ($t) => [
                'member_id' => $t->project->client_id,
                'transaction_id' => $t->id,
                'invoice' => "INV-{$datePrefix}-".str_pad($t->id, 6, '0', STR_PAD_LEFT),
                'created_at' => $now,
                'updated_at' => $now,
            ])
            ->toArray();

        if ($transactionInvoices) {
            Invoice::insert($transactionInvoices);
            $this->command->info('Created '.count($transactionInvoices).' invoices for deposits via transactions.');
        }

        // Invoices for deposits without transactions and withdrawals
        $balanceInvoices = Balance::query()
            ->whereDoesntHave('invoice')
            ->where(fn ($q) => $q->where('process', 'withdrawal')->orWhereNull('project_id'))
            ->get(['id', 'member_id', 'process'])
            ->map(fn ($b) => [
                'member_id' => $b->member_id,
                'balance_id' => $b->id,
                'invoice' => "INV-{$datePrefix}-".($b->process === 'withdrawal' ? 'W' : 'D').str_pad($b->id, 6, '0', STR_PAD_LEFT),
                'created_at' => $now,
                'updated_at' => $now,
            ])
            ->toArray();

        if ($balanceInvoices) {
            Invoice::insert($balanceInvoices);
            $this->command->info('Created '.count($balanceInvoices).' invoices for withdrawals and direct deposits.');
        }

        // Edge case: deposits with projects but no transactions
        $edgeCaseInvoices = Balance::query()
            ->where('process', 'deposit')
            ->whereNotNull('project_id')
            ->whereDoesntHave('invoice')
            ->with('project.transaction')
            ->get()
            ->filter(fn ($b) => ! $b->project?->transaction)
            ->map(fn ($b) => [
                'member_id' => $b->member_id,
                'balance_id' => $b->id,
                'invoice' => "INV-{$datePrefix}-B".str_pad($b->id, 6, '0', STR_PAD_LEFT),
                'created_at' => $now,
                'updated_at' => $now,
            ])
            ->toArray();

        if ($edgeCaseInvoices) {
            Invoice::insert($edgeCaseInvoices);
            $this->command->info('Created '.count($edgeCaseInvoices).' invoices for deposits without transactions.');
        }
    }
}
