<?php

namespace App\Providers;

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
        \Illuminate\Validation\Rules\Password::defaults(function () {
            // ANSSI & Robustness: 12 chars, mixed case, numbers, symbols, and uncompromised check
            return \Illuminate\Validation\Rules\Password::min(12)
                ->mixedCase()
                ->numbers()
                ->symbols()
                ->uncompromised();
        });

        // Gate asking: Can this user access the logs?
        \Illuminate\Support\Facades\Gate::define('access-logs', function (\App\Models\User $user) {
            return $user->isAdmin();
        });
    }
}
