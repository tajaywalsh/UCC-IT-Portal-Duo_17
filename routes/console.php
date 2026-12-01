<?php

/**
 * Source-file documentation:
 * routes/console.php contains application source code.
 * It defines the behavior, data structure, or framework integration for this project.
 */
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');
