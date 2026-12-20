<?php

namespace App\Providers;

use App\Enums\UserRole;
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
        Gate::define('create-project', function (User $user) {
            return $user->role === UserRole::MANAGER;
        });

        Gate::define('create-user', function (User $user) {
            return $user->role === UserRole::HR;
        });

        Gate::define('approve-task', function (User $user) {
            return in_array($user->role, [UserRole::TL, UserRole::MANAGER, UserRole::CTO], true);
        });
    }
}
