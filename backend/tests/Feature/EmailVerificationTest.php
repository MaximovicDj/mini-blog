<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class EmailVerificationTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_signed_link_verifies_email_and_redirects_to_the_frontend(): void
    {
        $user = User::factory()->unverified()->create();
        $url = URL::temporarySignedRoute('verification.verify', now()->addMinutes(60), [
            'id' => $user->id, 'hash' => sha1($user->email),
        ]);

        $this->actingAs($user, 'web')->get($url)->assertRedirect(config('app.frontend_url').'/dashboard?verified=1');

        $this->assertTrue($user->fresh()->hasVerifiedEmail());
    }

    public function test_verification_returns_403_for_an_invalid_signature(): void
    {
        $user = User::factory()->unverified()->create();

        $this->actingAs($user, 'web')->getJson('/email/verify/'.$user->id.'/'.sha1($user->email).'?signature=invalid')
            ->assertForbidden();

        $this->assertFalse($user->fresh()->hasVerifiedEmail());
    }

    public function test_verification_returns_403_for_another_users_link(): void
    {
        $user = User::factory()->unverified()->create();
        $otherUser = User::factory()->unverified()->create();
        $url = URL::temporarySignedRoute('verification.verify', now()->addMinutes(60), [
            'id' => $otherUser->id, 'hash' => sha1($otherUser->email),
        ]);

        $this->actingAs($user, 'web')->getJson($url)->assertForbidden();

        $this->assertFalse($otherUser->fresh()->hasVerifiedEmail());
    }

    public function test_guests_receive_401_when_resending_verification(): void
    {
        $this->postJson('/email/verification-notification')->assertUnauthorized();
    }

    public function test_unverified_users_can_resend_verification(): void
    {
        $user = User::factory()->unverified()->create();
        Notification::fake();

        $this->actingAs($user, 'web')->postJson('/email/verification-notification')->assertStatus(202);

        Notification::assertSentTo($user, VerifyEmail::class);
    }

    public function test_verification_email_links_to_the_frontend_with_a_valid_backend_signature(): void
    {
        $user = User::factory()->unverified()->create();
        $frontendUrl = (new VerifyEmail)->toMail($user)->actionUrl;
        $this->assertStringStartsWith(config('app.frontend_url').'/verify-email/'.$user->id.'/'.sha1($user->email).'?', $frontendUrl);
        $backendUrl = route('verification.verify', ['id' => $user->id, 'hash' => sha1($user->email)])
            .'?'.parse_url($frontendUrl, PHP_URL_QUERY);

        $this->actingAs($user, 'web')->getJson($backendUrl)->assertNoContent();

        $this->assertTrue($user->fresh()->hasVerifiedEmail());
    }

    public function test_backoffice_returns_401_for_guests(): void
    {
        $this->getJson('/api/backoffice/user')->assertUnauthorized();
    }

    public function test_backoffice_returns_403_for_unverified_users(): void
    {
        $user = User::factory()->unverified()->create();

        $this->actingAs($user, 'web')->getJson('/api/backoffice/user')
            ->assertForbidden()->assertJsonPath('message', 'Your email address is not verified.');
    }

    public function test_verified_users_can_access_the_backoffice(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user, 'web')->getJson('/api/backoffice/user')
            ->assertOk()->assertJsonPath('data.id', $user->id);
    }

    public function test_expired_verification_link_returns_403_without_verifying_email(): void
    {
        $this->freezeTime();
        $user = User::factory()->unverified()->create();
        $url = URL::temporarySignedRoute('verification.verify', now()->addMinutes(60), [
            'id' => $user->id, 'hash' => sha1($user->email),
        ]);
        $this->travel(61)->minutes();

        $this->actingAs($user, 'web')->getJson($url)->assertForbidden();

        $this->assertFalse($user->fresh()->hasVerifiedEmail());
    }
}
