<?php

namespace App\Services;

use App\Contracts\DepositRepositoryInterface;
use App\Contracts\VoucherServiceInterface;
use App\Models\Balance;
use App\Models\Member;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Throwable;

class DepositService
{
    public function __construct(
        private DepositRepositoryInterface $depositRepository,
        private BalanceService $balanceService,
        private VoucherServiceInterface $voucherService
    ) {}

    public function createDeposit(Member $client, array $data): Balance
    {
        try {
            return DB::transaction(function () use ($client, $data) {
                // 1. Verify project belongs to client
                $project = $this->depositRepository->findProjectForClient(
                    $data['project_id'],
                    $client->id
                );

                if (! $project) {
                    throw new \InvalidArgumentException('Project not found or does not belong to client.');
                }

                // 2. Apply voucher first (before creating balance) if provided
                if (! empty($data['voucher_code'])) {
                    $this->voucherService->applyVoucherToProject(
                        $client->id,
                        $project->id,
                        $data['voucher_code']
                    );
                }

                // 3. Create balance record
                $balance = $this->depositRepository->createDeposit([
                    'member_id' => $client->id,
                    'amount' => $data['amount'],
                    'project_id' => $project->id,
                ]);

                // 4. Calculate total amount with commission, tax, and discount
                $details = $this->balanceService->calculateOperationDetails($balance);

                // 5. Create transaction record
                $transaction = $this->depositRepository->createTransaction([
                    'transaction' => 'TXN-'.strtoupper(uniqid()),
                    'project_id' => $project->id,
                    'client_id' => $client->id,
                    'amount' => $details['totalAmount'],
                    'data' => [
                        'base_amount' => $details['baseAmount'],
                        'commission' => $details['commission'],
                        'tax' => $details['tax'],
                        'discount' => $details['discount'],
                        'voucher_code' => $details['voucherCode'],
                    ],
                ]);

                return $this->depositRepository->refreshBalanceWithRelations($balance);
            });
        } catch (\InvalidArgumentException $e) {
            // Log validation errors
            Log::warning('Deposit validation failed', [
                'client_id' => $client->id,
                'data' => $data,
                'error' => $e->getMessage(),
            ]);
            throw $e;
        } catch (Throwable $e) {
            // Log unexpected errors
            Log::error('Deposit transaction failed', [
                'client_id' => $client->id,
                'data' => $data,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            throw new \RuntimeException('Failed to process deposit. Please try again later.', 0, $e);
        }
    }
}
