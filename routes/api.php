<?php

use App\Http\Controllers\Api\OperationController;
use App\Http\Controllers\Api\VoucherController;
use Illuminate\Support\Facades\Route;

Route::middleware(['authenticated'])->group(function () {
    Route::apiResource('operations', OperationController::class)->only(['index', 'show']);
    
    Route::middleware('client')->group(function () {
        Route::post('/vouchers/calculate-discount', [VoucherController::class, 'calculateDiscount'])
            ->name('vouchers.calculate');
    });
});
