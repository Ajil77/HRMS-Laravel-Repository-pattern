<?php

namespace App\Providers;

use App\Models\Department;
use App\Models\Permission;
use App\Models\User;
use App\Policies\DepartmentPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    protected $policies = [
        Department::class => DepartmentPolicy::class,
    ];

    public function register(): void
    {
        //

    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
        Gate::define('accessAdminDashboard', function ($user) {
            return $user->roles->contains('name', 'superAdmin');
        });

        Gate::define('accessEmployeeDashboard', function ($user) {
            return $user->roles->contains(function ($role) {
                return in_array($role->name, ['employee', 'Project_Manager', 'TL']);
            });
        });

        Gate::define('accessHRDashboard', function ($user) {
            return $user->roles->contains('name', 'HR');
        });
        Gate::define('accessClientDashboard', function ($user) {
            return $user->roles->contains('name', 'Client');
        });

        Gate::define('accessCeoDashboard', function ($user) {
            return $user->roles->contains('name', 'ceo');
        });

        Gate::before(function (User $user, string $ability) {
            if ($user->roles()->where('name', $ability)->exists()) {
                return true;
            }

            // Returning null falls back to normal policy/gate checks
            return null;
        });

        //  for working the can
        try {
            Permission::get()->each(function ($permission) {
                Gate::define($permission->name, function ($user) use ($permission) {
                    return $user->hasPermission($permission->name);
                    // Note: Ensure your User model has a hasPermission() method defined
                });
            });
        } catch (\Exception $e) {
            // Prevents migration failure before the tables exist
            report($e);
        }
    }
}
