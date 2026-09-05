<?php

namespace App\Providers;

use Illuminate\Auth\Middleware\RedirectIfAuthenticated;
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
        // The app has no 'dashboard'/'home' route, so the framework default would send an
        // already-authenticated user hitting a guest-only route (e.g. /login) to '/', which
        // itself redirects back to /login locally — an infinite redirect loop. Send them to
        // the admin panel instead.
        RedirectIfAuthenticated::redirectUsing(fn () => '/admin');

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
