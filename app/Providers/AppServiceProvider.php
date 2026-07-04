<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

use App\Repositories\Interfaces\UserRepositoryInterface;
use App\Repositories\UserRepository;
use App\Repositories\Interfaces\ProductRepositoryInterface;
use App\Repositories\ProductRepository;
use App\Repositories\Interfaces\FinanceRepositoryInterface;
use App\Repositories\FinanceRepository;
use App\Repositories\Interfaces\LogisticsRepositoryInterface;
use App\Repositories\LogisticsRepository;
use App\Repositories\Interfaces\HRRepositoryInterface;
use App\Repositories\HRRepository;
use App\Repositories\Interfaces\SalesRepositoryInterface;
use App\Repositories\SalesRepository;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        $this->app->bind(UserRepositoryInterface::class, UserRepository::class);
        $this->app->bind(ProductRepositoryInterface::class, ProductRepository::class);
        $this->app->bind(FinanceRepositoryInterface::class, FinanceRepository::class);
        $this->app->bind(LogisticsRepositoryInterface::class, LogisticsRepository::class);
        $this->app->bind(HRRepositoryInterface::class, HRRepository::class);
        $this->app->bind(SalesRepositoryInterface::class, SalesRepository::class);
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        //
    }
}
