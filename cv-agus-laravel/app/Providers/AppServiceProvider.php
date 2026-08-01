<?php

namespace App\Providers;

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
        // Restrict sensitive admin-only actions (e.g. full-data sync).
        Gate::define('is-admin', function ($user) {
            return $user->isAdmin();
        });

        // Only admins can manage user accounts.
        Gate::define('manage-users', function ($user) {
            return $user->isAdmin();
        });
    }
}
