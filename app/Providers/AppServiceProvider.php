<?php

namespace App\Providers;

use App\Models\User;
use App\Policies\PermissionPolicy;
use App\Policies\RolePolicy;
use App\View\Composers\NavigationComposer;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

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
        Gate::before(function ($user, string $ability) {
            return ($user instanceof User && $user->hasRole('Super Admin')) ? true : null;
        });

        Gate::policy(Role::class, RolePolicy::class);
        Gate::policy(Permission::class, PermissionPolicy::class);

        View::composer(['welcome', 'about', 'donate', 'donations.*', 'gallery.*', 'gallery', 'alumni.*', 'alumni', 'careers.*', 'careers', 'jobs.*', 'reports.*', 'bootstrap-demo', 'programs.*', 'updates.*', 'facilities.*', 'trainings.*', 'trainings', 'team.*', 'messages.*', 'partials.*', 'layouts.*'], NavigationComposer::class);
    }
}
