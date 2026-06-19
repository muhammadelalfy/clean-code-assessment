<?php

namespace Tests\Feature\Api;

use App\Enums\MemberType;
use App\Enums\OperationStatus;
use App\Models\Balance;
use App\Models\Invoice;
use App\Models\Member;
use App\Models\Project;
use App\Models\Transaction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BalanceInvoiceApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_deposit_invoice_appears_in_operations_list(): void
    {
        // Create client with deposit and invoice
        $client = Member::factory()->create(['type' => MemberType::CLIENT]);
        $project = Project::factory()->create(['client_id' => $client->id]);
        
        $balance = Balance::factory()->deposit()->create([
            'member_id' => $client->id,
            'project_id' => $project->id,
            'action' => OperationStatus::COMPLETED,
        ]);
        
        $transaction = Transaction::factory()->create([
            'project_id' => $project->id,
            'client_id' => $client->id,
        ]);
        
        $invoice = Invoice::create([
            'member_id' => $client->id,
            'transaction_id' => $transaction->id,
            'invoice' => 'INV-20251204-1',
        ]);

        // Act as authenticated client
        $this->actingAs($client, 'client');
        
        $response = $this->getJson('/api/operations');
        
        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    '*' => [
                        'id',
                        'processType',
                        'invoiceNumber',
                    ]
                ]
            ]);
        
        $operations = $response->json('data');
        $operation = collect($operations)->firstWhere('id', $balance->id);
        
        $this->assertNotNull($operation, 'Operation not found in response');
        $this->assertNotNull($operation['invoiceNumber'], 'Invoice number should not be null');
        $this->assertStringStartsWith('INV-', $operation['invoiceNumber']);
    }

    public function test_withdrawal_invoice_appears_for_freelancer(): void
    {
        // Create freelancer with withdrawal and invoice
        $freelancer = Member::factory()->create(['type' => MemberType::FREELANCER]);
        $project = Project::factory()->create(['freelancer_id' => $freelancer->id]);
        
        $balance = Balance::factory()->create([
            'member_id' => $freelancer->id,
            'project_id' => $project->id,
            'process' => \App\Enums\OperationType::WITHDRAWAL,
            'action' => OperationStatus::COMPLETED,
            'amount' => 100,
        ]);
        
        $invoice = Invoice::create([
            'member_id' => $freelancer->id,
            'balance_id' => $balance->id,
            'invoice' => 'INV-20251204-W1',
        ]);

        // Act as authenticated freelancer
        $this->actingAs($freelancer, 'freelancer');
        
        $response = $this->getJson('/api/operations');
        
        $response->assertStatus(200);
        
        $operations = $response->json('data');
        $operation = collect($operations)->firstWhere('id', $balance->id);
        
        $this->assertNotNull($operation, 'Operation not found in response');
        $this->assertNotNull($operation['invoiceNumber'], 'Invoice number should not be null');
        $this->assertStringStartsWith('INV-', $operation['invoiceNumber']);
        $this->assertStringContainsString('-W', $operation['invoiceNumber'], 'Withdrawal invoice should contain -W');
    }

    public function test_operation_without_invoice_has_null_invoice_number(): void
    {
        $client = Member::factory()->create(['type' => MemberType::CLIENT]);
        $project = Project::factory()->create(['client_id' => $client->id]);
        
        // Create balance without invoice
        $balance = Balance::factory()->deposit()->create([
            'member_id' => $client->id,
            'project_id' => $project->id,
            'action' => OperationStatus::COMPLETED,
        ]);

        // Act as authenticated client
        $this->actingAs($client, 'client');
        
        $response = $this->getJson('/api/operations');
        
        $response->assertStatus(200);
        
        $operations = $response->json('data');
        $operation = collect($operations)->firstWhere('id', $balance->id);
        
        $this->assertNotNull($operation);
        $this->assertNull($operation['invoiceNumber']);
    }
}
