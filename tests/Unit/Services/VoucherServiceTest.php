<?php

namespace Tests\Unit\Services;

use App\Contracts\VoucherServiceInterface;
use App\Models\Member;
use App\Models\Project;
use App\Models\Voucher;
use App\Models\VoucherRedeem;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VoucherServiceTest extends TestCase
{
    use RefreshDatabase;

    private VoucherServiceInterface $voucherService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->voucherService = app(VoucherServiceInterface::class);
    }

    public function test_returns_zero_discount_when_no_voucher_exists(): void
    {
        $member = Member::factory()->create();
        $project = Project::factory()->create();

        $result = $this->voucherService->getDiscountForProject(
            $member->id,
            $project->id,
            100.00
        );

        $this->assertEquals(0, $result['discount']);
        $this->assertNull($result['code']);
    }

    public function test_returns_discount_for_valid_voucher(): void
    {
        $member = Member::factory()->create();
        $project = Project::factory()->create();
        $voucher = Voucher::factory()->create([
            'code' => 'TEST10',
            'type' => 'percentage',
            'value' => 10,
            'is_active' => true,
        ]);

        VoucherRedeem::factory()->create([
            'voucher_id' => $voucher->id,
            'member_id' => $member->id,
            'redeem' => true,
            'projects' => (string) $project->id,
        ]);

        $result = $this->voucherService->getDiscountForProject(
            $member->id,
            $project->id,
            100.00
        );

        $this->assertEquals(10.00, $result['discount']);
        $this->assertEquals('TEST10', $result['code']);
    }

    public function test_returns_zero_discount_for_inactive_voucher(): void
    {
        $member = Member::factory()->create();
        $project = Project::factory()->create();
        $voucher = Voucher::factory()->create([
            'is_active' => false,
        ]);

        VoucherRedeem::factory()->create([
            'voucher_id' => $voucher->id,
            'member_id' => $member->id,
            'redeem' => true,
            'projects' => (string) $project->id,
        ]);

        $result = $this->voucherService->getDiscountForProject(
            $member->id,
            $project->id,
            100.00
        );

        $this->assertEquals(0, $result['discount']);
        $this->assertNull($result['code']);
    }

    public function test_applies_voucher_to_new_project(): void
    {
        $member = Member::factory()->create();
        $project = Project::factory()->create();
        $voucher = Voucher::factory()->create([
            'code' => 'NEWCODE',
            'is_active' => true,
            'used_count' => 0,
        ]);

        $this->voucherService->applyVoucherToProject(
            $member->id,
            $project->id,
            'NEWCODE'
        );

        $this->assertDatabaseHas('voucher_redeem', [
            'voucher_id' => $voucher->id,
            'member_id' => $member->id,
            'redeem' => true,
            'projects' => (string) $project->id,
        ]);

        $this->assertEquals(1, $voucher->fresh()->used_count);
    }

    public function test_adds_project_to_existing_voucher_redeem(): void
    {
        $member = Member::factory()->create();
        $project1 = Project::factory()->create();
        $project2 = Project::factory()->create();
        $voucher = Voucher::factory()->create([
            'code' => 'MULTI',
            'is_active' => true,
            'used_count' => 1,
        ]);

        VoucherRedeem::factory()->create([
            'voucher_id' => $voucher->id,
            'member_id' => $member->id,
            'redeem' => true,
            'projects' => (string) $project1->id,
        ]);

        $this->voucherService->applyVoucherToProject(
            $member->id,
            $project2->id,
            'MULTI'
        );

        $redeem = VoucherRedeem::where('voucher_id', $voucher->id)
            ->where('member_id', $member->id)
            ->first();

        $this->assertStringContainsString((string) $project1->id, $redeem->projects);
        $this->assertStringContainsString((string) $project2->id, $redeem->projects);
        $this->assertEquals(2, $voucher->fresh()->used_count);
    }

    public function test_does_not_apply_inactive_voucher(): void
    {
        $member = Member::factory()->create();
        $project = Project::factory()->create();
        Voucher::factory()->create([
            'code' => 'INACTIVE',
            'is_active' => false,
        ]);

        $this->voucherService->applyVoucherToProject(
            $member->id,
            $project->id,
            'INACTIVE'
        );

        $this->assertDatabaseMissing('voucher_redeem', [
            'member_id' => $member->id,
        ]);
    }

    public function test_does_not_duplicate_project_in_voucher_redeem(): void
    {
        $member = Member::factory()->create();
        $project = Project::factory()->create();
        $voucher = Voucher::factory()->create([
            'code' => 'DUP',
            'is_active' => true,
        ]);

        VoucherRedeem::factory()->create([
            'voucher_id' => $voucher->id,
            'member_id' => $member->id,
            'redeem' => true,
            'projects' => (string) $project->id,
        ]);

        $this->voucherService->applyVoucherToProject(
            $member->id,
            $project->id,
            'DUP'
        );

        $redeem = VoucherRedeem::where('voucher_id', $voucher->id)
            ->where('member_id', $member->id)
            ->first();

        // Should not have duplicate project IDs
        $this->assertEquals((string) $project->id, $redeem->projects);
    }
}
