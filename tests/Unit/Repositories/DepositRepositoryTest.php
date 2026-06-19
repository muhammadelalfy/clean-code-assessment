<?php

namespace Tests\Unit\Repositories;

use App\Contracts\DepositRepositoryInterface;
use App\Models\Balance;
use App\Models\Member;
use App\Models\Project;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DepositRepositoryTest extends TestCase
{
    use RefreshDatabase;

    private DepositRepositoryInterface $repository;

    protected function setUp(): void
    {
        parent::setUp();
        $this->repository = app(DepositRepositoryInterface::class);
    }

    public function test_create_deposit_increments_member_balance(): void
    {
        $member = Member::factory()->create([
            'type' => 'Client',
            'balance' => 500.00,
        ]);

        $project = Project::factory()->create([
            'client_id' => $member->id,
        ]);

        $this->repository->createDeposit([
            'member_id' => $member->id,
            'amount' => 1000.00,
            'project_id' => $project->id,
        ]);

        $member->refresh();

        $this->assertEquals(1500.00, $member->balance);
    }

    public function test_create_deposit_increments_from_zero_balance(): void
    {
        $member = Member::factory()->create([
            'type' => 'Client',
            'balance' => 0.00,
        ]);

        $project = Project::factory()->create([
            'client_id' => $member->id,
        ]);

        $this->repository->createDeposit([
            'member_id' => $member->id,
            'amount' => 250.50,
            'project_id' => $project->id,
        ]);

        $member->refresh();

        $this->assertEquals(250.50, $member->balance);
    }

    public function test_multiple_deposits_accumulate_balance(): void
    {
        $member = Member::factory()->create([
            'type' => 'Client',
            'balance' => 100.00,
        ]);

        $project = Project::factory()->create([
            'client_id' => $member->id,
        ]);

        // First deposit
        $this->repository->createDeposit([
            'member_id' => $member->id,
            'amount' => 200.00,
            'project_id' => $project->id,
        ]);

        // Second deposit
        $this->repository->createDeposit([
            'member_id' => $member->id,
            'amount' => 300.00,
            'project_id' => $project->id,
        ]);

        $member->refresh();

        $this->assertEquals(600.00, $member->balance);
    }

    public function test_create_deposit_creates_balance_record(): void
    {
        $member = Member::factory()->create([
            'type' => 'Client',
            'balance' => 0.00,
        ]);

        $project = Project::factory()->create([
            'client_id' => $member->id,
        ]);

        $balance = $this->repository->createDeposit([
            'member_id' => $member->id,
            'amount' => 500.00,
            'project_id' => $project->id,
        ]);

        $this->assertInstanceOf(Balance::class, $balance);
        $this->assertEquals($member->id, $balance->member_id);
        $this->assertEquals(500.00, $balance->amount);
        $this->assertEquals($project->id, $balance->project_id);
    }
}
