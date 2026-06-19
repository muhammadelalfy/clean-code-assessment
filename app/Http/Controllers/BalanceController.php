<?php

namespace App\Http\Controllers;

use App\Contracts\AuthServiceInterface;
use App\Services\BalanceService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BalanceController extends Controller
{
    public function __construct(
        private BalanceService $balanceService,
        private AuthServiceInterface $authService
    ) {}

    public function index(): View
    {
        return view('operations.index');
    }

    public function getOperations(Request $request): JsonResponse
    {
        $perPage = $request->input('per_page', 10);
        
        $user = $this->authService->getCurrentUser();
        $memberType = $user?->type->value;
        
        $operations = $this->balanceService->getOperationsList($perPage, $user?->id, $memberType);
        $totalBalance = $this->balanceService->getTotalBalance($user?->id, $memberType);

        return $operations->additional([
            'totalBalance' => $totalBalance,
        ])->response();
    }

    public function show(int $id): JsonResponse
    {
        $operation = $this->balanceService->getOperationDetails($id);

        if (!$operation) {
            return response()->json([
                'message' => 'العملية غير موجودة',
            ], 404);
        }

        return $operation->response();
    }
}
