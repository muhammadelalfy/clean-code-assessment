<?php

namespace Tests\Unit\Services;

use App\Contracts\BalanceRepositoryInterface;
use App\Contracts\CommissionCalculatorInterface;
use App\Contracts\VoucherServiceInterface;
use App\Enums\MemberType;
use App\Enums\OperationStatus;
use App\Enums\OperationType;
use App\Models\Balance;
use App\Models\Member;
use App\Models\Project;
use App\Services\BalanceService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Mockery;
use Tests\TestCase;

class BalanceServiceTest extends TestCase
{
    use RefreshDatabase;
    private BalanceService $balanceService;

    private $balanceRepository;

    private $commissionCalculator;

    private $voucherService;

    protected function setUp(): void
    {
        parent::setUp();

        $this->balanceRepository = Mockery::mock(BalanceRepositoryInterface::class);
        $this->commissionCalculator = Mockery::mock(CommissionCalculatorInterface::class);
        $this->voucherService = Mockery::mock(VoucherServiceInterface::class);

        $this->balanceService = new BalanceService(
            $this->balanceRepository,
            $this->commissionCalculator,
            $this->voucherService
        );
    }

    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }

    public function test_calculates_deposit_operation_details_correctly(): void
    {
        $member = new Member(['type' => MemberType::CLIENT]);
        $member->id = 1;
        $project = new Project;
        $project->id = 1;

        $balance = new Balance([
            'process' => OperationType::DEPOSIT,
            'amount' => 100.00,
            'project_id' => 1,
        ]);
        $balance->setRelation('member', $member);
        $balance->setRelation('project', $project);

        $this->commissionCalculator
            ->shouldReceive('calculate')
            ->once()
            ->with(100.00, Mockery::type(Member::class))
            ->andReturn([
                'commission' => 8.00,
                'commission_rate' => 8,
                'tax' => 1.20,
                'tax_rate' => 15,
            ]);

        $this->voucherService
            ->shouldReceive('getDiscountForProject')
            ->once()
            ->with(1, 1, 100.00)
            ->andReturn(['discount' => 10.00, 'code' => 'TEST10']);

        $result = $this->balanceService->calculateOperationDetails($balance);

        $this->assertEquals(100.00, $result['baseAmount']);
        $this->assertEquals(8.00, $result['commission']);
        $this->assertEquals(1.20, $result['tax']);
        $this->assertEquals(10.00, $result['discount']);
        $this->assertEquals('TEST10', $result['voucherCode']);
        // Total = 100 + 8 + 1.20 - 10 = 99.20
        $this->assertEquals(99.20, $result['totalAmount']);
    }

    public function test_calculates_withdrawal_operation_details_correctly(): void
    {
        $member = new Member(['id' => 1, 'type' => MemberType::FREELANCER]);

        $balance = new Balance([
            'process' => OperationType::WITHDRAWAL,
            'amount' => 100.00,
        ]);
        $balance->setRelation('member', $member);

        $this->commissionCalculator
            ->shouldReceive('calculate')
            ->once()
            ->with(100.00, Mockery::type(Member::class))
            ->andReturn([
                'commission' => 15.00,
                'commission_rate' => 15,
                'tax' => 2.25,
                'tax_rate' => 15,
            ]);

        $result = $this->balanceService->calculateOperationDetails($balance);

        $this->assertEquals(100.00, $result['baseAmount']);
        $this->assertEquals(15.00, $result['commission']);
        $this->assertEquals(2.25, $result['tax']);
        $this->assertEquals(0, $result['discount']);
        $this->assertNull($result['voucherCode']);
        // Total = 100 - 15 - 2.25 = 82.75
        $this->assertEquals(82.75, $result['totalAmount']);
    }

    public function test_does_not_check_voucher_for_withdrawal(): void
    {
        $member = new Member(['id' => 1, 'type' => MemberType::CLIENT]);
        $project = new Project(['id' => 1]);

        $balance = new Balance([
            'process' => OperationType::WITHDRAWAL,
            'amount' => 100.00,
            'project_id' => 1,
        ]);
        $balance->setRelation('member', $member);
        $balance->setRelation('project', $project);

        $this->commissionCalculator
            ->shouldReceive('calculate')
            ->once()
            ->andReturn([
                'commission' => 8.00,
                'commission_rate' => 8,
                'tax' => 1.20,
                'tax_rate' => 15,
            ]);

        // Voucher service should NOT be called for withdrawals
        $this->voucherService->shouldNotReceive('getDiscountForProject');

        $result = $this->balanceService->calculateOperationDetails($balance);

        $this->assertEquals(0, $result['discount']);
        $this->assertNull($result['voucherCode']);
    }

    public function test_get_total_balance_calculates_with_commission_and_tax(): void
    {
        // Use real service from container for integration test
        $realService = app(BalanceService::class);
        
        $member = Member::factory()->create(['type' => MemberType::CLIENT]);
        $project = Project::factory()->create(['client_id' => $member->id]);

        // Create a deposit: Base 100
        // Commission (8%): 8, Tax (15% of 8): 1.20
        // Total deposit: 100 + 8 + 1.20 = 109.20
        Balance::factory()->deposit()->create([
            'member_id' => $member->id,
            'project_id' => $project->id,
            'amount' => 100.00,
            'action' => OperationStatus::COMPLETED,
        ]);

        $totalBalance = $realService->getTotalBalance($member->id);

        // Expected: 109.20 (deposit with commission and tax)
        $this->assertEquals(109.20, $totalBalance);
    }

    public function test_get_total_balance_includes_withdrawals_with_deductions(): void
    {
        // Use real service from container for integration test
        $realService = app(BalanceService::class);
        
        $member = Member::factory()->create(['type' => MemberType::CLIENT]);
        $project1 = Project::factory()->create(['client_id' => $member->id]);
        $project2 = Project::factory()->create(['client_id' => $member->id]);

        // Deposit: 100 + 8 + 1.20 = 109.20
        Balance::factory()->deposit()->create([
            'member_id' => $member->id,
            'project_id' => $project1->id,
            'amount' => 100.00,
            'action' => OperationStatus::COMPLETED,
        ]);

        // Withdrawal: 50 - 4 - 0.60 = 45.40
        Balance::factory()->create([
            'member_id' => $member->id,
            'project_id' => $project2->id,
            'amount' => 50.00,
            'process' => OperationType::WITHDRAWAL,
            'action' => OperationStatus::COMPLETED,
        ]);

        $totalBalance = $realService->getTotalBalance($member->id);

        // Expected: 109.20 - 45.40 = 63.80
        $this->assertEquals(63.80, $totalBalance);
    }

    public function test_get_total_balance_returns_zero_for_null_member_id(): void
    {
        $totalBalance = $this->balanceService->getTotalBalance(null);

        $this->assertEquals(0.00, $totalBalance);
    }

    public function test_get_total_balance_returns_zero_for_non_existent_member(): void
    {
        $totalBalance = $this->balanceService->getTotalBalance(99999);

        $this->assertEquals(0.00, $totalBalance);
    }

    public function test_get_total_balance_returns_zero_for_member_with_no_operations(): void
    {
        $member = Member::factory()->create(['type' => MemberType::CLIENT]);

        $totalBalance = $this->balanceService->getTotalBalance($member->id);

        $this->assertEquals(0.00, $totalBalance);
    }
}
