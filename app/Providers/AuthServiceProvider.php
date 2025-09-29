<?php

namespace App\Providers;

use App\Http\Middleware\AdminMiddleware;
use App\Providers\CustomUserProvider;
use Illuminate\Auth\AuthManager;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        //
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        // Register the custom user provider
        Auth::provider('custom', function ($app, array $config) {
            return new CustomUserProvider(
                $app->make('hash'),
                $config['model']
            );
        });

        // Define gates for role-based permissions
        Gate::define('admin', function ($user) {
            return $user->role === 'admin';
        });
    }
}
