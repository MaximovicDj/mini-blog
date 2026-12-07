<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use PHPUnit\Framework\Attributes\TestWith;
use Tests\TestCase;

class PasswordResetTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_forgot_password_sends_a_link_to_the_frontend(): void
    {
        config(['app.frontend_url' => 'https://app.example.test']);
        $user = User::factory()->create(['email' => 'ana+blog@example.com']);
        Notification::fake();

        $this->postJson('/forgot-password', ['email' => $user->email])->assertOk();

        Notification::assertSentTo($user, ResetPassword::class, function (ResetPassword $notification) use ($user): bool {
            $this->assertSame('https://app.example.test/reset-password?'.http_build_query([
                'token' => $notification->token, 'email' => 'ana+blog@example.com',
            ]), $notification->toMail($user)->actionUrl);

            return true;
        });
        $this->assertDatabaseHas('password_reset_tokens', ['email' => $user->email]);
    }

    public function test_reset_password_saves_the_new_password_and_consumes_the_token(): void
    {
        $user = User::factory()->create();
        $token = Password::broker()->createToken($user);

        $this->postJson('/reset-password', [
            'email' => $user->email, 'token' => $token,
            'password' => 'new-secure-password', 'password_confirmation' => 'new-secure-password',
        ])->assertOk();

        $this->assertTrue(Hash::check('new-secure-password', $user->fresh()->password));
        $this->assertDatabaseMissing('password_reset_tokens', ['email' => $user->email]);
    }

    public function test_reset_password_returns_422_for_an_invalid_token(): void
    {
        $user = User::factory()->create();

        $this->postJson('/reset-password', [
            'email' => $user->email, 'token' => 'invalid-token',
            'password' => 'new-secure-password', 'password_confirmation' => 'new-secure-password',
        ])->assertUnprocessable()->assertInvalid(['email' => 'This password reset token is invalid.']);

        $this->assertTrue(Hash::check('password', $user->fresh()->password));
    }

    public function test_reset_password_returns_422_for_an_expired_token(): void
    {
        $this->freezeTime();
        $user = User::factory()->create();
        $token = Password::broker()->createToken($user);
        $this->travel(61)->minutes();

        $this->postJson('/reset-password', [
            'email' => $user->email, 'token' => $token,
            'password' => 'new-secure-password', 'password_confirmation' => 'new-secure-password',
        ])->assertUnprocessable()->assertInvalid(['email']);

        $this->assertTrue(Hash::check('password', $user->fresh()->password));
    }

    #[TestWith(['invalid-email'])]
    #[TestWith([['unexpected']])]
    public function test_forgot_password_returns_422_for_invalid_email(string|array $email): void
    {
        Notification::fake();

        $this->postJson('/forgot-password', ['email' => $email])
            ->assertUnprocessable()->assertInvalid(['email']);

        Notification::assertNothingSent();
    }

    #[TestWith(['short', 'short', 'password'])]
    #[TestWith(['new-secure-password', 'different-password', 'password'])]
    #[TestWith(['new-secure-password', '', 'password_confirmation'])]
    public function test_reset_password_returns_422_for_invalid_password_input(string $password, string $confirmation, string $field): void
    {
        $user = User::factory()->create();
        $token = Password::broker()->createToken($user);

        $this->postJson('/reset-password', [
            'email' => $user->email, 'token' => $token,
            'password' => $password, 'password_confirmation' => $confirmation,
        ])->assertUnprocessable()->assertInvalid([$field]);

        $this->assertTrue(Hash::check('password', $user->fresh()->password));
        $this->assertDatabaseHas('password_reset_tokens', ['email' => $user->email]);
    }
}
