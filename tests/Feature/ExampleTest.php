<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * Root URL redirects to backend login page.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');
        $response->assertRedirect(route('backend.login'));

        $loginResponse = $this->get(route('backend.login'));
        $loginResponse->assertStatus(200);
    }
}
