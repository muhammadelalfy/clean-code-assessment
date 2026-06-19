<?php

namespace Tests\Unit\Services;

use App\Contracts\AuthServiceInterface;
use App\Enums\MemberType;
use App\Models\Member;
use App\Services\AuthService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthServiceTest extends TestCase
{
    use RefreshDatabase;

    private AuthServiceInterface $authService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->authService = new AuthService;
    }

    public function test_returns_client_when_authenticated_as_client(): void
    {
        $client = Member::factory()->create(['type' => MemberType::CLIENT]);

        auth()->guard('client')->login($client);

        $user = $this->authService->getCurrentUser();

        $this->assertNotNull($user);
        $this->assertEquals($client->id, $user->id);
        $this->assertEquals(MemberType::CLIENT, $user->type);
    }

    public function test_returns_freelancer_when_authenticated_as_freelancer(): void
    {
        $freelancer = Member::factory()->create(['type' => MemberType::FREELANCER]);

        auth()->guard('freelancer')->login($freelancer);

        $user = $this->authService->getCurrentUser();

        $this->assertNotNull($user);
        $this->assertEquals($freelancer->id, $user->id);
        $this->assertEquals(MemberType::FREELANCER, $user->type);
    }

    public function test_returns_null_when_not_authenticated(): void
    {
        $user = $this->authService->getCurrentUser();

        $this->assertNull($user);
    }

    public function test_returns_client_guard_name_when_authenticated_as_client(): void
    {
        $client = Member::factory()->create(['type' => MemberType::CLIENT]);
        auth()->guard('client')->login($client);

        $guardName = $this->authService->getCurrentGuardName();

        $this->assertEquals('client', $guardName);
    }

    public function test_returns_freelancer_guard_name_when_authenticated_as_freelancer(): void
    {
        $freelancer = Member::factory()->create(['type' => MemberType::FREELANCER]);
        auth()->guard('freelancer')->login($freelancer);

        $guardName = $this->authService->getCurrentGuardName();

        $this->assertEquals('freelancer', $guardName);
    }

    public function test_returns_null_guard_name_when_not_authenticated(): void
    {
        $guardName = $this->authService->getCurrentGuardName();

        $this->assertNull($guardName);
    }

    public function test_returns_client_dashboard_route_for_client(): void
    {
        $client = Member::factory()->create(['type' => MemberType::CLIENT]);
        auth()->guard('client')->login($client);

        $route = $this->authService->getDashboardRoute();

        $this->assertEquals('client.dashboard', $route);
    }

    public function test_returns_freelancer_dashboard_route_for_freelancer(): void
    {
        $freelancer = Member::factory()->create(['type' => MemberType::FREELANCER]);
        auth()->guard('freelancer')->login($freelancer);

        $route = $this->authService->getDashboardRoute();

        $this->assertEquals('freelancer.dashboard', $route);
    }

    public function test_prefers_client_guard_when_both_authenticated(): void
    {
        $client = Member::factory()->create(['type' => MemberType::CLIENT]);
        $freelancer = Member::factory()->create(['type' => MemberType::FREELANCER]);

        auth()->guard('client')->login($client);
        auth()->guard('freelancer')->login($freelancer);

        $user = $this->authService->getCurrentUser();
        $guardName = $this->authService->getCurrentGuardName();

        $this->assertEquals($client->id, $user->id);
        $this->assertEquals('client', $guardName);
    }
}
