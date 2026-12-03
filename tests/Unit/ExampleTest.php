<?php

/**
 * Source-file documentation:
 * tests/Unit/ExampleTest.php contains application source code.
 * It defines the behavior, data structure, or framework integration for this project.
 */
namespace Tests\Unit;

use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\TestCase;

/**
 * Implements the ExampleTest class used by this application.
 */
class ExampleTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Executes the test_that_true_is_true operation for this file.
     */
    public function test_that_true_is_true(): void
    {
        $this->assertTrue(true);
    }
}
