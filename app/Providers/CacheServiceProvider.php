<?php

namespace App\Providers;

use App\Models\Employee;
use App\Models\Branche;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\ServiceProvider;

class CacheServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        
        //Employee Cache count
        Cache::rememberForever(
            "system.employee.count",
            fn () => Employee::count());

        //Employee Cache count trashed
        Cache::rememberForever(
            "system.employee.count.trashed",
            fn () => Employee::onlyTrashed()->count());

        //Branches Cache list
        Cache::rememberForever(
            "system.branches.list",
            fn () => Branche::pluck('name', 'id'));

    }
}
