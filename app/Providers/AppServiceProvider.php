<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

use App\Models\Product;
use App\Policies\ProductPolicy;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * Mapping Policy
     */
    protected $policies = [
        Product::class => ProductPolicy::class,
    ];

    /**
     * Register services
     */
    public function boot(): void
    {
        $this->registerPolicies();

        // ✅ Gate export-product
        Gate::define('export-product', function ($user) {
            return $user->role === 'admin';
        });

         Gate::define('isAdmin', function ($user) {
            return strtolower($user->role) === 'admin';
        });
    }
}