<?php

namespace App\Providers;

use App\Models\User;
use App\Policies\EmployeePolicy;
use Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use View;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    // protected $policies = [
    //     User::class => EmployeePolicy::class,
    // ];

    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // notifications
        View::composer('layouts.header', function ($view) {
            if (Auth::check()) {

                $notifications = Auth::user()->unreadNotifications()->take(5)->get();
            } else {
                $notifications = collect();
            }

            $view->with('notifications', $notifications);
        });
        Gate::policy(User::class, EmployeePolicy::class);

        // for admin attendance
        // Standalone attendance gate definition
        Gate::define('view-attendance-admin', function ($user) {
            return $user->roles->contains(function ($role) {
                return in_array($role->name, ['superAdmin', 'TL', 'HR', 'Project_Manager', 'ceo']);
            });
        });

    }
}
