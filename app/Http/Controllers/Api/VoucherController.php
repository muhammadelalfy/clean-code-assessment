<?php

namespace App\Http\Controllers\Api;

use App\Contracts\VoucherRepositoryInterface;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class VoucherController extends Controller
{
    public function __construct(
        private VoucherRepositoryInterface $voucherRepository
    ) {}

    public function calculateDiscount(Request $request): JsonResponse
    {
        $voucherCode = $request->input('voucher_code');
        $amount = (float) $request->input('amount');
        $projectId = (int) $request->input('project_id');

        if (! $voucherCode || ! $amount || ! $projectId) {
            return response()->json(['discount' => 0]);
        }

        // Get authenticated user (client)
        $user = auth()->guard('client')->user();

        if (! $user) {
            return response()->json(['discount' => 0]);
        }

        // Find voucher
        $voucher = $this->voucherRepository->findVoucherByCode($voucherCode);

        if (! $voucher || ! $voucher->is_active) {
            return response()->json(['discount' => 0, 'message' => 'كود الخصم غير صالح']);
        }

        // Check if voucher is already redeemed for this project
        $voucherRedeem = $this->voucherRepository->findVoucherRedeemByVoucherAndMember(
            $voucher->id,
            $user->id
        );

        if ($voucherRedeem && $voucherRedeem->hasProject($projectId)) {
            return response()->json(['discount' => 0, 'message' => 'تم استخدام هذا الكود مسبقاً على هذا المشروع']);
        }

        // Calculate discount
        $discount = $voucher->calculateDiscount($amount);

        return response()->json([
            'discount' => round($discount, 2),
            'voucher_code' => $voucher->code,
            'message' => 'تم تطبيق الخصم بنجاح',
        ]);
    }
}
