<?php

namespace App\Providers;

use App\Models\Payroll;
use App\Models\Subscriber;
use App\Observers\PayrollObserver;
use App\Observers\SubscriberObserver;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Paginator::useBootstrap();
        Subscriber::observe(SubscriberObserver::class);
        Payroll::observe(PayrollObserver::class);
    }
}
