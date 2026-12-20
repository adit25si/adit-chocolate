<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Tests\TestCase;

class PasswordResetTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_forgot_password_uses_the_password_broker_and_sends_a_reset_notification(): void
    {
        Notification::fake();
        $user = User::factory()->create(['email' => 'pelanggan@example.test']);

        $this->get(route('password.request'))
            ->assertOk()
            ->assertSee('Lupa Password');

        $this->post(route('password.email'), ['email' => $user->email])
            ->assertRedirect(route('password.request'))
            ->assertSessionHas('status');

        Notification::assertSentTo($user, ResetPassword::class);
    }

    public function test_forgot_password_uses_a_generic_response_for_unknown_email_addresses(): void
    {
        Notification::fake();

        $this->from(route('password.request'))
            ->post(route('password.email'), ['email' => 'unknown@example.test'])
            ->assertRedirect(route('password.request'))
            ->assertSessionHas('status');

        Notification::assertNothingSent();
    }

    public function test_reset_password_changes_the_hash_and_allows_login_with_the_new_password(): void
    {
        $user = User::factory()->create([
            'email' => 'pelanggan@example.test',
            'password' => Hash::make('old-password'),
        ]);
        $token = Password::createToken($user);

        $this->get(route('password.reset', ['token' => $token, 'email' => $user->email]))
            ->assertOk()
            ->assertSee('Password Baru');

        $this->post(route('password.update'), [
            'token' => $token,
            'email' => $user->email,
            'password' => 'new-password-123',
            'password_confirmation' => 'new-password-123',
        ])
            ->assertRedirect(route('login'))
            ->assertSessionHas('status', 'Password berhasil diperbarui. Silakan login dengan password baru.');

        $user->refresh();
        $this->assertTrue(Hash::check('new-password-123', $user->password));
        $this->assertFalse(Hash::check('old-password', $user->password));

        $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'new-password-123',
        ])->assertRedirect(route('customer.home'));

        $this->assertAuthenticatedAs($user);
    }

    public function test_reset_password_rejects_an_invalid_token_without_changing_the_password(): void
    {
        $user = User::factory()->create([
            'email' => 'pelanggan@example.test',
            'password' => Hash::make('old-password'),
        ]);

        $this->from(route('password.reset', ['token' => 'invalid-token', 'email' => $user->email]))
            ->post(route('password.update'), [
                'token' => 'invalid-token',
                'email' => $user->email,
                'password' => 'new-password-123',
                'password_confirmation' => 'new-password-123',
            ])
            ->assertRedirect(route('password.reset', ['token' => 'invalid-token', 'email' => $user->email]))
            ->assertSessionHasErrors('email');

        $this->assertTrue(Hash::check('old-password', $user->fresh()->password));
    }

    public function test_forgot_password_shows_an_error_instead_of_crashing_when_mail_cannot_be_sent(): void
    {
        $user = User::factory()->create(['email' => 'pelanggan@example.test']);
        Password::shouldReceive('sendResetLink')->andThrow(new \RuntimeException('SMTP down'));

        $this->from(route('password.request'))
            ->post(route('password.email'), ['email' => $user->email])
            ->assertRedirect(route('password.request'))
            ->assertSessionHasErrors('email');
    }
}
