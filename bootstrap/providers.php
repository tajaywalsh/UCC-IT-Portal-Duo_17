<?php

/**
 * Source-file documentation:
 * bootstrap/providers.php contains application source code.
 * It defines the behavior, data structure, or framework integration for this project.
 */
use App\Providers\AppServiceProvider;
use App\Providers\FortifyServiceProvider;

return [
    AppServiceProvider::class,
    FortifyServiceProvider::class,
];
