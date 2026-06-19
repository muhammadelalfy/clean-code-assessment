<?php

namespace App\Http\Controllers;

use App\Contracts\AuthServiceInterface;
use App\Http\Requests\StoreWithdrawalRequest;
use App\Services\WithdrawalService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class WithdrawalController extends Controller
{
    public function __construct(
        private WithdrawalService $withdrawalService,
        private AuthServiceInterface $authService
    ) {}

    public function create(): View
    {
        $user = $this->authService->getCurrentUser();
        
        $availableProjects = $this->withdrawalService->getUserProjects($user);

        return view('withdrawals.create', compact('availableProjects'));
    }

    public function store(StoreWithdrawalRequest $request): RedirectResponse
    {
        try {
            $user = $this->authService->getCurrentUser();
            
            $balance = $this->withdrawalService->createWithdrawal($request->validated(), $user);

            $dashboardRoute = $this->authService->getDashboardRoute();
            
            return redirect()
                ->route($dashboardRoute)
                ->with('success', 'تمت عملية السحب بنجاح');
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', 'حدث خطأ أثناء عملية السحب: ' . $e->getMessage());
        }
    }
}
