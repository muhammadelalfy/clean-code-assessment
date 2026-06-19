<?php

namespace App\Http\Controllers\Api;

use App\Contracts\AuthServiceInterface;
use App\Http\Controllers\Controller;
use App\Services\BalanceService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class OperationController extends Controller
{
    public function __construct(
        private BalanceService $balanceService,
        private AuthServiceInterface $authService
    ) {}

    /**
     * Display a listing of operations.
     */
    public function index(Request $request): JsonResponse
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

    /**
     * Display the specified operation.
     */
    public function show(int $id): JsonResponse
    {
        $operation = $this->balanceService->getOperationDetails($id);

        if (!$operation) {
            return response()->json([
                'message' => 'Operation not found',
            ], 404);
        }

        return $operation->response();
    }
}
