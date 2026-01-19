<?php

namespace App\Providers;

// use Illuminate\Support\Facades\Gate;
use App\Models\Employee;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        // 'App\Models\Model' => 'App\Policies\ModelPolicy',
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        foreach (config('abilities') as $ability) {
            Gate::define($ability, function (Employee $employee) use ($ability) {
                foreach ($employee->roles as $role) {
                    if (in_array($ability, $role->abilities)) {
                        return true;
                    }
                }
                return false;
            });
        }

    }
}
