<?php

namespace Database\Seeders;

use App\Models\Balance;
use App\Models\Member;
use App\Models\Project;
use Illuminate\Database\Seeder;

class UpdateMemberBalancesSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Calculating member balances...');

        // Reset all balances to 0 first
        Member::query()->update(['balance' => 0]);

        // Update freelancers balance: sum of completed projects budget
        $freelancersUpdated = 0;
        Member::where('type', 'Freelancer')
            ->whereHas('freelancerProjects', function ($query) {
                $query->where('status', 'completed')->whereHas('transaction');
            })
            ->chunk(100, function ($freelancers) use (&$freelancersUpdated) {
                foreach ($freelancers as $freelancer) {
                    $totalBalance = Project::where('freelancer_id', $freelancer->id)
                        ->where('status', 'completed')
                        ->whereHas('transaction')
                        ->sum('budget');

                    if ($totalBalance > 0) {
                        $freelancer->update(['balance' => $totalBalance]);
                        $freelancersUpdated++;
                    }
                }
            });

        $this->command->info("Updated {$freelancersUpdated} freelancers balances.");

        // Update clients balance: sum of deposits - sum of withdrawals
        $clientsUpdated = 0;
        Member::where('type', 'Client')
            ->whereHas('balanceOperations')
            ->chunk(100, function ($clients) use (&$clientsUpdated) {
                foreach ($clients as $client) {
                    $deposits = Balance::where('member_id', $client->id)
                        ->deposit()
                        ->completed()
                        ->sum('amount');

                    $withdrawals = Balance::where('member_id', $client->id)
                        ->withdrawal()
                        ->completed()
                        ->sum('amount');

                    $totalBalance = $deposits - abs($withdrawals);

                    $client->update(['balance' => $totalBalance]);
                    $clientsUpdated++;
                }
            });

        $this->command->info("Updated {$clientsUpdated} clients balances.");
    }
}

