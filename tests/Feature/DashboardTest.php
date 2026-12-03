<?php

/**
 * Source-file documentation:
 * tests/Feature/DashboardTest.php contains application source code.
 * It defines the behavior, data structure, or framework integration for this project.
 */
namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Implements the DashboardTest class used by this application.
 */
class DashboardTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Executes the test_guests_are_redirected_to_the_login_page operation for this file.
     */
    public function test_guests_are_redirected_to_the_login_page(): void
    {
        $response = $this->get(route('dashboard'));
        $response->assertRedirect(route('login'));
    }

    /**
     * Executes the test_authenticated_users_can_visit_the_dashboard operation for this file.
     */
    public function test_authenticated_users_can_visit_the_dashboard(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $response = $this->get(route('dashboard'));
        $response->assertOk();
    }
}
