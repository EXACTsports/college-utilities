<?php

declare(strict_types=1);

return [
    /*
    |--------------------------------------------------------------------------
    | PrepHero Utilities Configuration
    |--------------------------------------------------------------------------
    |
    | This file contains configuration options for the PrepHero Utilities
    | package. You can publish this configuration file to your application
    | using: php artisan vendor:publish --tag=prephero-utilities-config
    |
    */

    'enabled' => env('PREPHERO_UTILITIES_ENABLED', true),
];
