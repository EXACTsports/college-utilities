<?php

declare(strict_types=1);

namespace ExactSports\CollegeUtilities;

use Illuminate\Support\ServiceProvider;

/**
 * Service provider for the College Utilities package
 */
class CollegeUtilitiesServiceProvider extends ServiceProvider
{
    /**
     * Register any application services
     */
    public function register(): void
    {
        $this->mergeConfigFrom(
            __DIR__.'/../config/college-utilities.php',
            'college-utilities'
        );
    }

    /**
     * Bootstrap any application services
     */
    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__.'/../config/college-utilities.php' => config_path('college-utilities.php'),
            ], 'college-utilities-config');
        }
    }
}
