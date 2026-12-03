<?php

/**
 * Source-file documentation:
 * tests/TestCase.php contains application source code.
 * It defines the behavior, data structure, or framework integration for this project.
 */
namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Laravel\Fortify\Features;

/**
 * Implements the TestCase class used by this application.
 */
abstract class TestCase extends BaseTestCase
{
    /**
     * Executes the skipUnlessFortifyHas operation for this file.
     */
    protected function skipUnlessFortifyHas(string $feature, ?string $message = null): void
    {
        if (! Features::enabled($feature)) {
            $this->markTestSkipped($message ?? "Fortify feature [{$feature}] is not enabled.");
        }
    }
}
