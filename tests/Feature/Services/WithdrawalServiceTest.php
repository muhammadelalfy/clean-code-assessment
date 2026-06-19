<?php

namespace Tests\Feature\Services;

use App\Enums\MemberType;
use App\Enums\OperationStatus;
use App\Enums\OperationType;
use App\Models\Balance;
use App\Models\Member;
use App\Models\Project;
use App\Services\WithdrawalService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WithdrawalServiceTest extends TestCase
{
    use RefreshDatabase;

    private WithdrawalService $withdrawalService;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withdrawalService = app(WithdrawalService::class);
    }

    public function test_creates_withdrawal_for_client(): void
    {
        $client = Member::factory()->create(['type' => MemberType::CLIENT]);
        $project = Project::factory()->create(['client_id' => $client->id]);

        $data = [
            'project_id' => $project->id,
            'amount' => 100.00,
        ];

        $balance = $this->withdrawalService->createWithdrawal($data, $client);

        $this->assertDatabaseHas('balance', [
            'id' => $balance->id,
            'process' => OperationType::WITHDRAWAL->value,
            'member_id' => $client->id,
            'amount' => 100.00,
            'project_id' => $project->id,
            'action' => OperationStatus::COMPLETED->value,
        ]);
    }

    public function test_creates_withdrawal_for_freelancer(): void
    {
        $freelancer = Member::factory()->create(['type' => MemberType::FREELANCER]);
        $project = Project::factory()->create(['freelancer_id' => $freelancer->id]);

        $data = [
            'project_id' => $project->id,
            'amount' => 100.00,
        ];

        $balance = $this->withdrawalService->createWithdrawal($data, $freelancer);

        $this->assertDatabaseHas('balance', [
            'id' => $balance->id,
            'process' => OperationType::WITHDRAWAL->value,
            'member_id' => $freelancer->id,
            'amount' => 100.00,
            'project_id' => $project->id,
            'action' => OperationStatus::COMPLETED->value,
        ]);
    }

    public function test_calculates_withdrawal_details_for_client(): void
    {
        $client = Member::factory()->create(['type' => MemberType::CLIENT]);

        $result = $this->withdrawalService->calculateWithdrawalDetails(100.00, $client);

        $this->assertEquals(100.00, $result['base_amount']);
        $this->assertEquals(8.00, $result['commission']); // 8% of 100
        $this->assertEquals(8, $result['commission_rate']);
        $this->assertEquals(1.20, $result['tax']); // 15% of 8
        $this->assertEquals(15, $result['tax_rate']);
        $this->assertEquals(90.80, $result['final_amount']); // 100 - 8 - 1.20
    }

    public function test_calculates_withdrawal_details_for_freelancer(): void
    {
        $freelancer = Member::factory()->create(['type' => MemberType::FREELANCER]);

        $result = $this->withdrawalService->calculateWithdrawalDetails(100.00, $freelancer);

        $this->assertEquals(100.00, $result['base_amount']);
        $this->assertEquals(15.00, $result['commission']); // 15% of 100
        $this->assertEquals(15, $result['commission_rate']);
        $this->assertEquals(2.25, $result['tax']); // 15% of 15
        $this->assertEquals(15, $result['tax_rate']);
        $this->assertEquals(82.75, $result['final_amount']); // 100 - 15 - 2.25
    }

    public function test_gets_user_projects_with_completed_operations(): void
    {
        $client = Member::factory()->create(['type' => MemberType::CLIENT]);
        $project1 = Project::factory()->create(['client_id' => $client->id]);
        $project2 = Project::factory()->create(['client_id' => $client->id]);
        $project3 = Project::factory()->create(['client_id' => $client->id]);

        // Create completed deposit operations for project1 and project2
        Balance::factory()->deposit()->create([
            'member_id' => $client->id,
            'project_id' => $project1->id,
            'action' => OperationStatus::COMPLETED,
        ]);

        Balance::factory()->deposit()->create([
            'member_id' => $client->id,
            'project_id' => $project2->id,
            'action' => OperationStatus::COMPLETED,
        ]);

        // Create non-completed operation for project3
        Balance::factory()->create([
            'member_id' => $client->id,
            'project_id' => $project3->id,
            'action' => OperationStatus::PENDING,
        ]);

        $projects = $this->withdrawalService->getUserProjects($client);

        $this->assertCount(2, $projects);
        $this->assertTrue($projects->pluck('id')->contains($project1->id));
        $this->assertTrue($projects->pluck('id')->contains($project2->id));
        $this->assertFalse($projects->pluck('id')->contains($project3->id));
    }

    public function test_returns_empty_collection_when_user_has_no_projects(): void
    {
        $member = Member::factory()->create();

        $projects = $this->withdrawalService->getUserProjects($member);

        $this->assertCount(0, $projects);
    }

    public function test_freelancer_gets_only_completed_projects(): void
    {
        $freelancer = Member::factory()->create(['type' => MemberType::FREELANCER]);
        
        // Create completed project
        $completedProject = Project::factory()->create([
            'freelancer_id' => $freelancer->id,
            'status' => 'completed',
        ]);
        
        // Create active project
        $activeProject = Project::factory()->create([
            'freelancer_id' => $freelancer->id,
            'status' => 'active',
        ]);
        
        // Create pending project
        $pendingProject = Project::factory()->create([
            'freelancer_id' => $freelancer->id,
            'status' => 'pending',
        ]);

        $projects = $this->withdrawalService->getUserProjects($freelancer);

        $this->assertCount(1, $projects);
        $this->assertTrue($projects->pluck('id')->contains($completedProject->id));
        $this->assertFalse($projects->pluck('id')->contains($activeProject->id));
        $this->assertFalse($projects->pluck('id')->contains($pendingProject->id));
    }

    public function test_uses_database_transaction_for_withdrawal_creation(): void
    {
        $client = Member::factory()->create(['type' => MemberType::CLIENT]);
        $project = Project::factory()->create(['client_id' => $client->id]);

        $balanceCountBefore = Balance::count();

        $data = [
            'project_id' => $project->id,
            'amount' => 100.00,
        ];

        $balance = $this->withdrawalService->createWithdrawal($data, $client);

        // After successful withdrawal, count should increase
        $this->assertEquals($balanceCountBefore + 1, Balance::count());
    }

    public function test_withdrawal_does_not_create_transaction_record(): void
    {
        $client = Member::factory()->create(['type' => MemberType::CLIENT]);
        $project = Project::factory()->create(['client_id' => $client->id]);

        $data = [
            'project_id' => $project->id,
            'amount' => 100.00,
        ];

        $balance = $this->withdrawalService->createWithdrawal($data, $client);

        // Withdrawals should NOT have associated transactions
        $this->assertNull($project->fresh()->transaction);
    }

    public function test_creates_invoice_for_freelancer_withdrawal(): void
    {
        $freelancer = Member::factory()->create(['type' => MemberType::FREELANCER]);
        $project = Project::factory()->create(['freelancer_id' => $freelancer->id]);

        $data = [
            'project_id' => $project->id,
            'amount' => 100.00,
        ];

        $balance = $this->withdrawalService->createWithdrawal($data, $freelancer);

        // Freelancer withdrawals should create invoices
        $this->assertDatabaseHas('invoices', [
            'member_id' => $freelancer->id,
            'balance_id' => $balance->id,
        ]);

        $invoice = $balance->fresh()->invoice;
        $this->assertNotNull($invoice);
        $this->assertStringStartsWith('INV-', $invoice->invoice);
        $this->assertStringContainsString('-W', $invoice->invoice);
    }

    public function test_does_not_create_invoice_for_client_withdrawal(): void
    {
        $client = Member::factory()->create(['type' => MemberType::CLIENT]);
        $project = Project::factory()->create(['client_id' => $client->id]);

        $data = [
            'project_id' => $project->id,
            'amount' => 100.00,
        ];

        $balance = $this->withdrawalService->createWithdrawal($data, $client);

        // Client withdrawals should NOT create invoices
        $this->assertDatabaseMissing('invoices', [
            'balance_id' => $balance->id,
        ]);
    }
}
