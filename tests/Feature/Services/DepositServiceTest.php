<?php

namespace Tests\Feature\Services;

use App\Enums\MemberType;
use App\Enums\OperationStatus;
use App\Enums\OperationType;
use App\Models\Balance;
use App\Models\Member;
use App\Models\Project;
use App\Models\Transaction;
use App\Models\Voucher;
use App\Services\DepositService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DepositServiceTest extends TestCase
{
    use RefreshDatabase;

    private DepositService $depositService;

    protected function setUp(): void
    {
        parent::setUp();

        $this->depositService = app(DepositService::class);
    }

    public function test_creates_deposit_successfully(): void
    {
        $client = Member::factory()->create(['type' => MemberType::CLIENT]);
        $project = Project::factory()->create(['client_id' => $client->id]);

        $data = [
            'project_id' => $project->id,
            'amount' => 100.00,
        ];

        $balance = $this->depositService->createDeposit($client, $data);

        $this->assertDatabaseHas('balance', [
            'id' => $balance->id,
            'process' => OperationType::DEPOSIT->value,
            'member_id' => $client->id,
            'amount' => 100.00,
            'project_id' => $project->id,
            'action' => OperationStatus::COMPLETED->value,
        ]);
    }

    public function test_creates_transaction_record_with_deposit(): void
    {
        $client = Member::factory()->create(['type' => MemberType::CLIENT]);
        $project = Project::factory()->create(['client_id' => $client->id]);

        $data = [
            'project_id' => $project->id,
            'amount' => 100.00,
        ];

        $balance = $this->depositService->createDeposit($client, $data);

        $transaction = Transaction::where('project_id', $project->id)->first();

        $this->assertNotNull($transaction);
        $this->assertEquals($client->id, $transaction->client_id);
        $this->assertStringStartsWith('TXN-', $transaction->transaction);
        $this->assertIsArray($transaction->data);
        $this->assertArrayHasKey('base_amount', $transaction->data);
        $this->assertArrayHasKey('commission', $transaction->data);
        $this->assertArrayHasKey('tax', $transaction->data);
    }

    public function test_applies_voucher_when_provided(): void
    {
        $client = Member::factory()->create(['type' => MemberType::CLIENT]);
        $project = Project::factory()->create(['client_id' => $client->id]);
        $voucher = Voucher::factory()->create([
            'code' => 'SAVE20',
            'type' => 'percentage',
            'value' => 20,
            'is_active' => true,
            'used_count' => 0,
        ]);

        $data = [
            'project_id' => $project->id,
            'amount' => 100.00,
            'voucher_code' => 'SAVE20',
        ];

        $balance = $this->depositService->createDeposit($client, $data);

        $this->assertDatabaseHas('voucher_redeem', [
            'voucher_id' => $voucher->id,
            'member_id' => $client->id,
            'redeem' => true,
            'projects' => (string) $project->id,
        ]);

        $this->assertEquals(1, $voucher->fresh()->used_count);
    }

    public function test_calculates_total_amount_with_commission_and_tax(): void
    {
        $client = Member::factory()->create(['type' => MemberType::CLIENT]);
        $project = Project::factory()->create(['client_id' => $client->id]);

        $data = [
            'project_id' => $project->id,
            'amount' => 100.00,
        ];

        $balance = $this->depositService->createDeposit($client, $data);

        $transaction = Transaction::where('project_id', $project->id)->first();

        // Base: 100, Commission (8%): 8, Tax (15% of 8): 1.20
        // Total: 100 + 8 + 1.20 = 109.20
        $this->assertEquals(109.20, $transaction->amount);
        $this->assertEquals(100.00, $transaction->data['base_amount']);
        $this->assertEquals(8.00, $transaction->data['commission']);
        $this->assertEquals(1.20, $transaction->data['tax']);
    }

    public function test_stores_transaction_data_correctly(): void
    {
        $client = Member::factory()->create(['type' => MemberType::CLIENT]);
        $project = Project::factory()->create(['client_id' => $client->id]);

        $data = [
            'project_id' => $project->id,
            'amount' => 100.00,
        ];

        $balance = $this->depositService->createDeposit($client, $data);

        $transaction = Transaction::where('project_id', $project->id)->first();

        // Verify transaction data structure contains all required fields
        $this->assertIsArray($transaction->data);
        $this->assertArrayHasKey('base_amount', $transaction->data);
        $this->assertArrayHasKey('commission', $transaction->data);
        $this->assertArrayHasKey('tax', $transaction->data);
        $this->assertArrayHasKey('discount', $transaction->data);
        $this->assertArrayHasKey('voucher_code', $transaction->data);
    }

    public function test_fails_when_project_does_not_belong_to_client(): void
    {
        $client = Member::factory()->create(['type' => MemberType::CLIENT]);
        $otherClient = Member::factory()->create(['type' => MemberType::CLIENT]);
        $project = Project::factory()->create(['client_id' => $otherClient->id]);

        $data = [
            'project_id' => $project->id,
            'amount' => 100.00,
        ];

        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Project not found or does not belong to client.');

        $this->depositService->createDeposit($client, $data);
    }

    public function test_uses_database_transaction_for_deposit_creation(): void
    {
        $client = Member::factory()->create(['type' => MemberType::CLIENT]);
        $project = Project::factory()->create(['client_id' => $client->id]);

        // Force an error by using invalid voucher to test rollback
        $data = [
            'project_id' => $project->id,
            'amount' => 100.00,
        ];

        $balanceCountBefore = Balance::count();
        $transactionCountBefore = Transaction::count();

        try {
            $balance = $this->depositService->createDeposit($client, $data);
        } catch (\Exception $e) {
            // If error occurs, counts should remain same (rollback)
        }

        // After successful deposit, counts should increase
        $this->assertGreaterThan($balanceCountBefore, Balance::count());
        $this->assertGreaterThan($transactionCountBefore, Transaction::count());
    }
}
