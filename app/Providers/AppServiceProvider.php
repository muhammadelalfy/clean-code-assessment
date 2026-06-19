<?php

namespace App\Providers;

use App\Contracts\AuthServiceInterface;
use App\Contracts\BalanceRepositoryInterface;
use App\Contracts\CommissionCalculatorInterface;
use App\Contracts\DepositRepositoryInterface;
use App\Contracts\VoucherRepositoryInterface;
use App\Contracts\VoucherServiceInterface;
use App\Contracts\WithdrawalRepositoryInterface;
use App\Repositories\BalanceRepository;
use App\Repositories\DepositRepository;
use App\Repositories\VoucherRepository;
use App\Repositories\WithdrawalRepository;
use App\Services\AuthService;
use App\Services\Calculators\CommissionCalculator;
use App\Services\VoucherService;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Repository bindings
        $this->app->bind(BalanceRepositoryInterface::class, BalanceRepository::class);
        $this->app->bind(DepositRepositoryInterface::class, DepositRepository::class);
        $this->app->bind(WithdrawalRepositoryInterface::class, WithdrawalRepository::class);
        $this->app->bind(VoucherRepositoryInterface::class, VoucherRepository::class);

        // Service bindings
        $this->app->bind(CommissionCalculatorInterface::class, CommissionCalculator::class);
        $this->app->bind(VoucherServiceInterface::class, VoucherService::class);
        $this->app->bind(AuthServiceInterface::class, AuthService::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
