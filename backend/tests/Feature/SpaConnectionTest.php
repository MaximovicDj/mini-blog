<?php

namespace Tests\Feature;

use Tests\TestCase;

class SpaConnectionTest extends TestCase
{
    public function test_csrf_endpoint_sets_session_and_xsrf_cookies(): void
    {
        $this->getJson('/sanctum/csrf-cookie')->assertNoContent()
            ->assertCookie('XSRF-TOKEN')->assertCookie(config('session.cookie'));
    }

    public function test_frontend_origin_can_send_credentialed_auth_requests(): void
    {
        $this->options('/login', [], [
            'Origin' => 'http://localhost:5173',
            'Access-Control-Request-Method' => 'POST',
            'Access-Control-Request-Headers' => 'content-type,x-xsrf-token',
        ])->assertNoContent()
            ->assertHeader('Access-Control-Allow-Origin', 'http://localhost:5173')
            ->assertHeader('Access-Control-Allow-Credentials', 'true');
    }

    public function test_untrusted_origins_do_not_receive_cors_permission(): void
    {
        $this->options('/login', [], [
            'Origin' => 'https://untrusted.example',
            'Access-Control-Request-Method' => 'POST',
        ])->assertHeaderMissing('Access-Control-Allow-Origin');
    }

    public function test_login_returns_419_without_csrf_protection(): void
    {
        $this->app['env'] = 'local';

        $this->withHeader('Origin', 'http://localhost:5173')->postJson('/login', [
            'email' => 'ana@example.com', 'password' => 'password',
        ])->assertStatus(419);
    }

    public function test_auth_errors_include_cors_headers_for_the_frontend(): void
    {
        $this->withHeader('Origin', 'http://localhost:5173')->getJson('/api/user')
            ->assertUnauthorized()
            ->assertHeader('Access-Control-Allow-Origin', 'http://localhost:5173')
            ->assertHeader('Access-Control-Allow-Credentials', 'true');
    }

    public function test_login_accepts_a_valid_csrf_token_and_reaches_validation(): void
    {
        $this->app['env'] = 'local';

        $this->withSession(['_token' => 'test-csrf-token'])
            ->withHeaders(['Origin' => 'http://localhost:5173', 'X-CSRF-TOKEN' => 'test-csrf-token'])
            ->postJson('/login', [])->assertUnprocessable()->assertInvalid(['email', 'password']);
    }
}
