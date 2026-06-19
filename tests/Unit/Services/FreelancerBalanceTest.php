<?php

namespace Tests\Unit\Services;

use App\Enums\MemberType;
use App\Enums\OperationStatus;
use App\Enums\OperationType;
use App\Models\Balance;
use App\Models\Member;
use App\Models\Project;
use App\Models\Transaction;
use App\Services\BalanceService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FreelancerBalanceTest extends TestCase
{
    use RefreshDatabase;

    private BalanceService $balanceService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->balanceService = app(BalanceService::class);
    }

    public function test_freelancer_sees_available_balance_from_member_table(): void
    {
        $freelancer = Member::factory()->create([
            'type' => MemberType::FREELANCER,
            'balance' => 1500.00,
        ]);

        $totalBalance = $this->balanceService->getTotalBalance($freelancer->id, 'freelancer');

        $this->assertEquals(1500.00, $totalBalance);
    }

    public function test_freelancer_balance_reflects_member_table_value(): void
    {
        $freelancer = Member::factory()->create([
            'type' => MemberType::FREELANCER,
            'balance' => 700.00,
        ]);

        // Create withdrawal (this is just for history, balance already updated in member table)
        Balance::factory()->create([
            'member_id' => $freelancer->id,
            'process' => OperationType::WITHDRAWAL,
            'action' => OperationStatus::COMPLETED,
            'amount' => 300.00,
        ]);

        $totalBalance = $this->balanceService->getTotalBalance($freelancer->id, 'freelancer');

        $this->assertEquals(700.00, $totalBalance);
    }

    public function test_freelancer_balance_comes_from_member_table(): void
    {
        $freelancer = Member::factory()->create([
            'type' => MemberType::FREELANCER,
            'balance' => 1000.00, // This is calculated by UpdateMemberBalancesSeeder
        ]);

        $totalBalance = $this->balanceService->getTotalBalance($freelancer->id, 'freelancer');

        $this->assertEquals(1000.00, $totalBalance);
    }

    public function test_freelancer_with_zero_balance_in_member_table(): void
    {
        $freelancer = Member::factory()->create([
            'type' => MemberType::FREELANCER,
            'balance' => 0.00,
        ]);

        $totalBalance = $this->balanceService->getTotalBalance($freelancer->id, 'freelancer');

        $this->assertEquals(0.00, $totalBalance);
    }
}