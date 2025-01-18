<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Las policies se descubren por convención (App\Policies\{Modelo}Policy).
        Gate::define('access-admin', fn (User $user) => $user->isStaff());
    }
}
