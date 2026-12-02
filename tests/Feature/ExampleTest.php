<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }

    public function test_registration_form_uses_https_behind_a_proxy(): void
    {
        $this->withServerVariables([
            'HTTP_HOST' => 'frontend-mentalcare.test',
            'HTTP_X_FORWARDED_HOST' => 'frontend-mentalcare.test',
            'HTTP_X_FORWARDED_PROTO' => 'https',
            'HTTP_X_FORWARDED_PORT' => '443',
        ])
            ->get('/register')
            ->assertOk()
            ->assertSee('action="https://frontend-mentalcare.test/register"', false);
    }
}
