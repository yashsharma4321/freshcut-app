<?php

namespace App\Providers;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Auth;
use App\Models\Role;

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
public function boot()
{
    view()->composer('*', function ($view) {
        $user = auth()->user();

        if ($user && $user->role) {
            $role = Role::where('name', $user->role)->first();

            $permissions = [];

            if ($role && is_array($role->permissions)) {
                $permissions = $role->permissions;
            }

            session(['user_permissions' => $permissions]);
        }
    });
}
}
