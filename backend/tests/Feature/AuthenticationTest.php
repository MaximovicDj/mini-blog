<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use PHPUnit\Framework\Attributes\TestWith;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_registration_creates_a_session_and_sends_verification_email(): void
    {
        Notification::fake();

        $response = $this->postJson('/register', [
            'name' => 'Ana', 'email' => 'Ana@example.com',
            'password' => 'secure-password', 'password_confirmation' => 'secure-password',
        ]);

        $response->assertCreated()->assertCookie(config('session.cookie'));
        $user = User::where('email', 'ana@example.com')->sole();
        $this->assertAuthenticatedAs($user, 'web');
        $this->assertTrue(Hash::check('secure-password', $user->password));
        $this->assertNull($user->email_verified_at);
        Notification::assertSentTo($user, VerifyEmail::class);
    }

    public function test_registration_returns_422_for_missing_fields(): void
    {
        Notification::fake();

        $this->postJson('/register', [])->assertUnprocessable()->assertInvalid([
            'name' => 'The name field is required.',
            'email' => 'The email field is required.',
            'password' => 'The password field is required.',
        ]);

        $this->assertDatabaseCount('users', 0);
        $this->assertGuest('web');
        Notification::assertNothingSent();
    }

    public function test_registration_returns_422_for_an_existing_email(): void
    {
        $user = User::factory()->create();
        Notification::fake();

        $this->postJson('/register', [
            'name' => 'Ana', 'email' => $user->email,
            'password' => 'secure-password', 'password_confirmation' => 'secure-password',
        ])->assertUnprocessable()->assertInvalid(['email' => 'The email has already been taken.']);

        $this->assertDatabaseCount('users', 1);
        Notification::assertNothingSent();
    }

    public function test_login_authenticates_with_a_session_cookie(): void
    {
        $user = User::factory()->create(['email' => 'ana@example.com']);

        $response = $this->postJson('/login', ['email' => 'ANA@example.com', 'password' => 'password']);

        $response->assertOk()->assertExactJson(['two_factor' => false])->assertCookie(config('session.cookie'));
        $this->assertAuthenticatedAs($user, 'web');
    }

    public function test_login_returns_422_for_incorrect_credentials(): void
    {
        $user = User::factory()->create();

        $this->postJson('/login', ['email' => $user->email, 'password' => 'incorrect'])
            ->assertUnprocessable()->assertInvalid(['email' => 'These credentials do not match our records.']);

        $this->assertGuest('web');
    }

    #[TestWith(['invalid-email', false, 'email'])]
    #[TestWith([['unexpected'], false, 'email'])]
    #[TestWith(['ana@example.com', 'invalid-boolean', 'remember'])]
    public function test_login_request_returns_422_for_invalid_input(string|array $email, bool|string $remember, string $field): void
    {
        $this->postJson('/login', ['email' => $email, 'password' => 'password', 'remember' => $remember])
            ->assertUnprocessable()->assertInvalid([$field]);

        $this->assertGuest('web');
    }

    #[TestWith(['email', 'invalid-email', 'email'])]
    #[TestWith(['password', 'short', 'password'])]
    #[TestWith(['password_confirmation', 'different-password', 'password'])]
    #[TestWith(['name', '', 'name'])]
    public function test_register_request_returns_422_for_invalid_input(string $key, string $value, string $field): void
    {
        Notification::fake();
        $data = [
            'name' => 'Ana', 'email' => 'ana@example.com',
            'password' => 'secure-password', 'password_confirmation' => 'secure-password',
        ];
        $data[$key] = $value;

        $this->postJson('/register', $data)->assertUnprocessable()->assertInvalid([$field]);

        $this->assertDatabaseCount('users', 0);
        $this->assertGuest('web');
        Notification::assertNothingSent();
    }

    public function test_api_authentication_restores_the_user_from_the_session_cookie(): void
    {
        $user = User::factory()->create();
        $login = $this->postJson('/login', ['email' => $user->email, 'password' => 'password']);
        $login->assertOk();
        $cookie = $login->getCookie(config('session.cookie'), false);
        $this->app['auth']->forgetGuards();
        $session = $this->app['session']->driver();
        $session->flush();
        $session->setId(null);

        $this->withCredentials()->withUnencryptedCookie($cookie->getName(), $cookie->getValue())
            ->withHeader('Origin', 'http://localhost:5173')->getJson('/api/user')
            ->assertOk()->assertJsonPath('data.id', $user->id);
    }

    public function test_login_returns_429_after_five_failed_attempts(): void
    {
        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->postJson('/login', ['email' => 'absent@example.com', 'password' => 'incorrect'])
                ->assertUnprocessable();
        }

        $this->postJson('/login', ['email' => 'absent@example.com', 'password' => 'incorrect'])
            ->assertTooManyRequests();

        $this->assertGuest('web');
    }

    public function test_user_endpoint_returns_401_for_guests(): void
    {
        $this->getJson('/api/user')->assertUnauthorized();
    }

    public function test_user_endpoint_returns_only_public_account_fields(): void
    {
        $user = User::factory()->unverified()->create();

        $this->actingAs($user, 'web')->withHeader('Origin', 'http://localhost:5173')
            ->getJson('/api/user')->assertOk()->assertExactJson(['data' => [
                'id' => $user->id, 'name' => $user->name, 'email' => $user->email,
                'email_verified_at' => null,
            ]]);
    }

    public function test_logout_clears_the_authenticated_session(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user, 'web')->postJson('/logout')->assertNoContent();

        $this->assertGuest('web');
        $this->app['auth']->forgetGuards();
        $this->getJson('/api/user')->assertUnauthorized();
    }

    public function test_changing_email_clears_verification_and_sends_a_new_notification(): void
    {
        $user = User::factory()->create();
        Notification::fake();

        $this->actingAs($user, 'web')->putJson('/user/profile-information', [
            'name' => 'Ana', 'email' => 'NEW@example.com',
        ])->assertOk();

        $this->assertDatabaseHas('users', [
            'id' => $user->id, 'name' => 'Ana', 'email' => 'new@example.com', 'email_verified_at' => null,
        ]);
        Notification::assertSentTo($user, VerifyEmail::class);
    }

    public function test_password_update_requires_the_current_password(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user, 'web')->putJson('/user/password', [
            'current_password' => 'incorrect',
            'password' => 'new-secure-password', 'password_confirmation' => 'new-secure-password',
        ])->assertUnprocessable()->assertInvalid(['current_password']);

        $this->assertTrue(Hash::check('password', $user->fresh()->password));
    }

    public function test_password_update_saves_the_new_password(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user, 'web')->putJson('/user/password', [
            'current_password' => 'password',
            'password' => 'new-secure-password', 'password_confirmation' => 'new-secure-password',
        ])->assertOk();

        $this->assertTrue(Hash::check('new-secure-password', $user->fresh()->password));
    }
}
