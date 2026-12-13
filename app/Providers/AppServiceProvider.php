<?php

namespace App\Providers;

use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Vite;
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
        Vite::prefetch(concurrency: 3);

        // Force HTTPS in production
        if ($this->app->environment('production') || env('APP_ENV') === 'production') {
            \Illuminate\Support\Facades\URL::forceScheme('https');
        }

        // super-admin bypasses all permission gates
        Gate::before(function ($user, $ability) {
            if ($user->hasRole('super-admin')) {
                return true;
            }
        });

        // Restrict Log Viewer access to Admin / super-admin users
        if (class_exists(\Opcodes\LogViewer\Facades\LogViewer::class)) {
            \Opcodes\LogViewer\Facades\LogViewer::auth(function ($request) {
                $user = $request->user();

                return $user !== null && $user->hasAnyRole(['Admin', 'super-admin']);
            });
        }

    }
}
