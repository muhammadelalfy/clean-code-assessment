<?php

namespace Tests\Unit\Repositories;

use App\Contracts\WithdrawalRepositoryInterface;
use App\Models\Balance;
use App\Models\Member;
use App\Models\Project;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WithdrawalRepositoryTest extends TestCase
{
    use RefreshDatabase;

    private WithdrawalRepositoryInterface $repository;

    protected function setUp(): void
    {
        parent::setUp();
        $this->repository = app(WithdrawalRepositoryInterface::class);
    }

    public function test_create_withdrawal_decrements_member_balance(): void
    {
        $member = Member::factory()->create([
            'type' => 'Freelancer',
            'balance' => 1000.00,
        ]);

        $project = Project::factory()->create([
            'freelancer_id' => $member->id,
        ]);

        $this->repository->createWithdrawal([
            'member_id' => $member->id,
            'amount' => 300.00,
            'project_id' => $project->id,
        ]);

        $member->refresh();

        $this->assertEquals(700.00, $member->balance);
    }

    public function test_create_withdrawal_decrements_to_zero(): void
    {
        $member = Member::factory()->create([
            'type' => 'Client',
            'balance' => 500.00,
        ]);

        $project = Project::factory()->create([
            'client_id' => $member->id,
        ]);

        $this->repository->createWithdrawal([
            'member_id' => $member->id,
            'amount' => 500.00,
            'project_id' => $project->id,
        ]);

        $member->refresh();

        $this->assertEquals(0.00, $member->balance);
    }

    public function test_multiple_withdrawals_accumulate_deductions(): void
    {
        $member = Member::factory()->create([
            'type' => 'Freelancer',
            'balance' => 1000.00,
        ]);

        $project = Project::factory()->create([
            'freelancer_id' => $member->id,
        ]);

        // First withdrawal
        $this->repository->createWithdrawal([
            'member_id' => $member->id,
            'amount' => 200.00,
            'project_id' => $project->id,
        ]);

        // Second withdrawal
        $this->repository->createWithdrawal([
            'member_id' => $member->id,
            'amount' => 150.00,
            'project_id' => $project->id,
        ]);

        $member->refresh();

        $this->assertEquals(650.00, $member->balance);
    }

    public function test_create_withdrawal_creates_balance_record(): void
    {
        $member = Member::factory()->create([
            'type' => 'Freelancer',
            'balance' => 500.00,
        ]);

        $project = Project::factory()->create([
            'freelancer_id' => $member->id,
        ]);

        $balance = $this->repository->createWithdrawal([
            'member_id' => $member->id,
            'amount' => 100.00,
            'project_id' => $project->id,
        ]);

        $this->assertInstanceOf(Balance::class, $balance);
        $this->assertEquals($member->id, $balance->member_id);
        $this->assertEquals(100.00, $balance->amount);
        $this->assertEquals($project->id, $balance->project_id);
    }

    public function test_deposit_and_withdrawal_balance_flow(): void
    {
        $member = Member::factory()->create([
            'type' => 'Client',
            'balance' => 0.00,
        ]);

        $project = Project::factory()->create([
            'client_id' => $member->id,
        ]);

        // Deposit
        $depositRepo = app(\App\Contracts\DepositRepositoryInterface::class);
        $depositRepo->createDeposit([
            'member_id' => $member->id,
            'amount' => 1000.00,
            'project_id' => $project->id,
        ]);

        $member->refresh();
        $this->assertEquals(1000.00, $member->balance);

        // Withdrawal
        $this->repository->createWithdrawal([
            'member_id' => $member->id,
            'amount' => 400.00,
            'project_id' => $project->id,
        ]);

        $member->refresh();
        $this->assertEquals(600.00, $member->balance);
    }
}
