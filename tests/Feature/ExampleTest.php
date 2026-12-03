<?php

/**
 * Source-file documentation:
 * tests/Feature/ExampleTest.php contains application source code.
 * It defines the behavior, data structure, or framework integration for this project.
 */
namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Implements the ExampleTest class used by this application.
 */
class ExampleTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Executes the test_returns_a_successful_response operation for this file.
     */
    public function test_returns_a_successful_response(): void
    {
        $response = $this->get(route('home'));

        $response->assertOk();
    }
}
