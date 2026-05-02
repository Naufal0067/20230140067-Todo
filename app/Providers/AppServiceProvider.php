<?php

namespace App\Providers;

use Dedoc\Scramble\Support\Generator\OpenApi;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;




use App\Models\Product;
use App\Policies\ProductPolicy;

use Illuminate\Support\Str;
use Dedoc\Scramble\Scramble;
use Illuminate\Routing\Route;
use Dedoc\Scramble\Support\Generator\SecurityScheme;



class AppServiceProvider extends ServiceProvider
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

        Gate::define('viewApiDocs', function () {
            return true;
        });
        Scramble::configure()
        ->routes(function (Route $route) {
            return Str::startsWith($route->uri, 'api/');
        })
        ->withDocumentTransformers(function (OpenApi $openApi) {
            $openApi->secure(
                SecurityScheme::http('bearer')
            );
        });
    }  
}