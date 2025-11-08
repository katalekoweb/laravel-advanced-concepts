<?php

namespace App\Providers;

use App\Http\Controllers\TransactionController;
use App\Interfaces\TransactionRepositoryInterface;
use App\Libs\CustomClass;
use App\Repositories\TransactionRepository;
use Illuminate\Support\ServiceProvider;

class RepositoryServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        // $this->app->singleton(TransactionRepositoryInterface::class, TransactionRepository::class);
        $this->app->bind("custom.facade", fn () => new CustomClass());

        // Context Binding - just pass an binding to a specific controller or class
        $this->app->when(TransactionController::class)
            ->needs(TransactionRepositoryInterface::class)
            ->give(TransactionRepository::class);
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
