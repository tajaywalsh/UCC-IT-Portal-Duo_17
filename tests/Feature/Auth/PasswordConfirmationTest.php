<?php

/**
 * Source-file documentation:
 * tests/Feature/Auth/PasswordConfirmationTest.php contains application source code.
 * It defines the behavior, data structure, or framework integration for this project.
 */
namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Implements the PasswordConfirmationTest class used by this application.
 */
class PasswordConfirmationTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Executes the test_confirm_password_screen_can_be_rendered operation for this file.
     */
    public function test_confirm_password_screen_can_be_rendered(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get(route('password.confirm'));

        $response->assertOk();
    }
}
