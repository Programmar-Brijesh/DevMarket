<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;
    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/home');

        $response->assertStatus(200);
    }

    public function test_social_login_redirects_gracefully_when_not_configured(): void
    {
        $response = $this->get(route('social.login', 'google'));

        $response->assertRedirect(route('login'));
        $response->assertSessionHas('info');
    }

    public function test_social_login_rejects_unsupported_provider(): void
    {
        $response = $this->get(route('social.login', 'unsupported'));

        $response->assertRedirect(route('login'));
        $response->assertSessionHas('error', 'Unsupported social authentication provider.');
    }
}
