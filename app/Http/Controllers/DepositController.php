<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreDepositRequest;
use App\Services\DepositService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class DepositController extends Controller
{
    public function __construct(
        private DepositService $depositService
    ) {}

    public function create(): View
    {
        $user = auth()->guard('client')->user();
        
        // Get user's projects that don't have deposits yet
        $availableProjects = app(\App\Contracts\DepositRepositoryInterface::class)
            ->getClientProjects($user);

        return view('deposits.create', compact('availableProjects'));
    }

    public function store(StoreDepositRequest $request): RedirectResponse
    {
        try {
            $user = auth()->guard('client')->user();
            
            $balance = $this->depositService->createDeposit($user, $request->validated());

            return redirect()
                ->route('client.dashboard')
                ->with('success', 'تمت عملية الإيداع بنجاح');
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', 'حدث خطأ أثناء عملية الإيداع: ' . $e->getMessage());
        }
    }
}
