<?php

namespace App\Providers;

use App\Actions\Fortify\CreateNewEmployee;
use App\Actions\Fortify\LoginEmployee;
use App\Actions\Fortify\ResetEmployeePassword;
use App\Actions\Fortify\UpdateEmployeePassword;
use App\Actions\Fortify\UpdateEmployeeProfileInformation;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;
use Laravel\Fortify\Actions\RedirectIfTwoFactorAuthenticatable;
use Laravel\Fortify\Fortify;

class FortifyServiceProvider extends ServiceProvider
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
        //*in Develpoer
        Fortify::createUsersUsing(CreateNewEmployee::class);
        //Fortify::updateUserProfileInformationUsing(UpdateEmployeeProfileInformation::class);
        //Fortify::updateUserPasswordsUsing(UpdateEmployeePassword::class);
        //Fortify::resetUserPasswordsUsing(ResetEmployeePassword::class);
        Fortify::redirectUserForTwoFactorAuthenticationUsing(RedirectIfTwoFactorAuthenticatable::class);
        Fortify::authenticateUsing(app(LoginEmployee::class));
        RateLimiter::for('login', function (Request $request) {
            $throttleKey = Str::transliterate(Str::lower($request->input(Fortify::username())) . '|' . $request->ip());

            return Limit::perMinute(5)->by($throttleKey);
        });

        RateLimiter::for('two-factor', function (Request $request) {
            return Limit::perMinute(5)->by($request->session()->get('login.id'));
        });

        Fortify::loginView('auth.login');
        Fortify::twoFactorChallengeView('auth.two-factor-challenge');
        //Fortify::resetPasswordView('auth.reset-password');
        Fortify::confirmPasswordView('auth.confirm-password');
        Fortify::registerView('auth.register');

    }
}
