<?php

namespace Tests\Unit\Services;

use App\Enums\MemberType;
use App\Models\Member;
use App\Models\Project;
use App\Services\WithdrawalService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WithdrawalServiceExceptionTest extends TestCase
{
    use RefreshDatabase;

    private WithdrawalService $withdrawalService;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withdrawalService = app(WithdrawalService::class);
    }

    public function test_throws_exception_when_insufficient_balance(): void
    {
        $member = Member::factory()->create([
            'type' => MemberType::CLIENT,
            'balance' => 50.00,
        ]);
        $project = Project::factory()->create(['client_id' => $member->id]);

        $data = [
            'project_id' => $project->id,
            'amount' => 100.00, // More than available balance
        ];

        $this->expectException(\DomainException::class);
        $this->expectExceptionMessage('Insufficient balance for withdrawal.');

        $this->withdrawalService->createWithdrawal($data, $member);
    }

    public function test_allows_withdrawal_with_sufficient_balance(): void
    {
        $member = Member::factory()->create([
            'type' => MemberType::CLIENT,
            'balance' => 150.00,
        ]);
        $project = Project::factory()->create(['client_id' => $member->id]);

        $data = [
            'project_id' => $project->id,
            'amount' => 50.00,
        ];

        $balance = $this->withdrawalService->createWithdrawal($data, $member);

        $this->assertNotNull($balance);
        $this->assertEquals(50.00, $balance->amount);
        
        // Verify balance was decremented
        $this->assertEquals(100.00, $member->fresh()->balance);
    }

    public function test_allows_withdrawal_with_exact_balance(): void
    {
        $member = Member::factory()->create([
            'type' => MemberType::FREELANCER,
            'balance' => 100.00,
        ]);
        $project = Project::factory()->create(['freelancer_id' => $member->id]);

        $data = [
            'project_id' => $project->id,
            'amount' => 100.00,
        ];

        $balance = $this->withdrawalService->createWithdrawal($data, $member);

        $this->assertNotNull($balance);
        $this->assertEquals(0.00, $member->fresh()->balance);
    }
}
