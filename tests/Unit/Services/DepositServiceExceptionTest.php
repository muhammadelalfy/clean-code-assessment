<?php

namespace Tests\Unit\Services;

use App\Enums\MemberType;
use App\Models\Member;
use App\Models\Project;
use App\Services\DepositService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DepositServiceExceptionTest extends TestCase
{
    use RefreshDatabase;

    private DepositService $depositService;

    protected function setUp(): void
    {
        parent::setUp();

        $this->depositService = app(DepositService::class);
    }

    public function test_throws_exception_when_project_not_found(): void
    {
        $client = Member::factory()->create(['type' => MemberType::CLIENT]);

        $data = [
            'project_id' => 99999, // Non-existent project
            'amount' => 100.00,
        ];

        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Project not found or does not belong to client.');

        $this->depositService->createDeposit($client, $data);
    }

    public function test_throws_exception_when_project_belongs_to_different_client(): void
    {
        $client1 = Member::factory()->create(['type' => MemberType::CLIENT]);
        $client2 = Member::factory()->create(['type' => MemberType::CLIENT]);
        $project = Project::factory()->create(['client_id' => $client1->id]);

        $data = [
            'project_id' => $project->id,
            'amount' => 100.00,
        ];

        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Project not found or does not belong to client.');

        $this->depositService->createDeposit($client2, $data);
    }
}
