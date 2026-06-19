<?php

use App\Http\Controllers\BalanceController;
use App\Http\Controllers\DepositController;
use App\Http\Controllers\WithdrawalController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Auth\AuthenticatedSessionController;

Route::middleware('guest')->group(function () {
    Route::get('/', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/', [AuthenticatedSessionController::class, 'store']);
});

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

Route::middleware(['client'])->group(function () {
    Route::get('/client/dashboard', [BalanceController::class, 'index'])->name('client.dashboard');
    Route::get('/deposits/create', [DepositController::class, 'create'])->name('deposits.create');
    Route::post('/deposits', [DepositController::class, 'store'])->name('deposits.store');
    Route::get('/client/withdrawals/create', [WithdrawalController::class, 'create'])->name('client.withdrawals.create');
    Route::post('/client/withdrawals', [WithdrawalController::class, 'store'])->name('client.withdrawals.store');
});

Route::middleware(['freelancer'])->group(function () {
    Route::get('/freelancer/dashboard', [BalanceController::class, 'index'])->name('freelancer.dashboard');
    Route::get('/freelancer/withdrawals/create', [WithdrawalController::class, 'create'])->name('freelancer.withdrawals.create');
    Route::post('/freelancer/withdrawals', [WithdrawalController::class, 'store'])->name('freelancer.withdrawals.store');
});

// Legacy route - redirects to appropriate dashboard
Route::get('/operations', function () {
    if (auth()->guard('client')->check()) {
        return redirect()->route('client.dashboard');
    }
    if (auth()->guard('freelancer')->check()) {
        return redirect()->route('freelancer.dashboard');
    }
    return redirect()->route('login');
})->name('operations.index');
