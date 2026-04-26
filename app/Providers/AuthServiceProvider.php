<?php

use Illuminate\Foundation\Support\Providers\AppServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        Gate::define('isAdmin', function ($user) {
            return strtolower($user->role) === 'admin';
        });
    }
}
