<?php

namespace App\Providers;

use App\Http\Controllers\TransactionController;
use App\Interfaces\TransactionRepositoryInterface;
use App\Libs\CustomClass;
use App\Repositories\TransactionRepository;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // dd($this->app);
        View::composer("*", function ($view) {
            $view->with("name", 'Julian Kataleko');
        });
    }
}
