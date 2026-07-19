<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Config;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        // Shared hosting: document root is parent of /app (fallback to Laravel public/)
        $this->app->bind('path.public', function () {
            $sharedPublic = base_path('..');
            if (is_file($sharedPublic . DIRECTORY_SEPARATOR . 'index.php')) {
                return $sharedPublic;
            }

            return base_path('public');
        });

        // Set default string length for old MySQL versions
        Schema::defaultStringLength(191);

        // Define Gate permission (example)
        Gate::define('index home', function ($user) {
            return $user->hasPermissionTo('index home');
        });

        // Load custom config constants (if needed)
        Config::set('constants', require app_path() . '/config/constants.php');
    }
}
