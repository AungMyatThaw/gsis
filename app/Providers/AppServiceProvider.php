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
        Gate::define('manage-home-carousel', function (User $user): bool {

            return in_array($user->role, ['super_admin', 'page_admin'], true);
            // if ($user !== null) {
            //     return in_array($user->role, ['super_admin', 'page_admin'], true);
            // }

            // // Temporary development access until login is implemented.
            // return app()->environment('local');
        });
    }
}
