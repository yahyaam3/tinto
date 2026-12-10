<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     */
    public function test_visitors_are_redirected_to_the_public_catalog(): void
    {
        $response = $this->get('/');

        $response->assertRedirect(route('productos.index'));
    }

    public function test_business_pages_require_authentication(): void
    {
        $this->get('/clientes')->assertRedirect(route('login'));
    }

    public function test_login_rejects_missing_credentials(): void
    {
        $this->from(route('login'))
            ->post(route('login.store'), [])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors(['email', 'password']);
    }
}
