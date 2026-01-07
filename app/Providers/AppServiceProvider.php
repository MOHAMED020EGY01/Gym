<?php

namespace App\Providers;

use App\Models\Branche;
use App\Models\Employee;
use App\Models\Payroll;
use App\Models\Subscriber;
use App\Observers\BrancheObserver;
use App\Observers\EmployeeObserver;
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
        /*
            Observers Register
        */
        Subscriber::observe(SubscriberObserver::class);
        Payroll::observe(PayrollObserver::class);
        Employee::observe(EmployeeObserver::class);
        Branche::observe(BrancheObserver::class);
    }
}
