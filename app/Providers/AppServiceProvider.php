<?php

namespace App\Providers;
use App\Models\User;
use Illuminate\Support\Facades\Gate;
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
        Gate::define('access-admin', function (User $user):bool {
            return $user->role === 'admin';
        });

        Gate::define('access-staff', function (User $user): bool {
            return in_array($user->role, ['admin', 'user'], true);
        });

        Gate::define('access-customer', function(User $user): bool{
            return $user->role === 'customer';
        });
    }
}
