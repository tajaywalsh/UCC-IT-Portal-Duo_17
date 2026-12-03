<?php

/**
 * Source-file documentation:
 * tests/Feature/Auth/RegistrationTest.php contains application source code.
 * It defines the behavior, data structure, or framework integration for this project.
 */
namespace Tests\Feature\Auth;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Fortify\Features;
use Tests\TestCase;

/**
 * Implements the RegistrationTest class used by this application.
 */
class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Executes the setUp operation for this file.
     */
    protected function setUp(): void
    {
        parent::setUp();

        $this->skipUnlessFortifyHas(Features::registration());
    }

    /**
     * Executes the test_registration_screen_can_be_rendered operation for this file.
     */
    public function test_registration_screen_can_be_rendered(): void
    {
        $response = $this->get(route('register'));

        $response->assertOk();
    }

    /**
     * Executes the test_new_users_can_register operation for this file.
     */
    public function test_new_users_can_register(): void
    {
        $response = $this->post(route('register.store'), [
            'name' => 'John Doe',
            'email' => 'test@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $response->assertSessionHasNoErrors()
            ->assertRedirect(route('dashboard', absolute: false));

        $this->assertAuthenticated();
    }
}
