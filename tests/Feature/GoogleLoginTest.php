<?php
namespace Tests\Feature;
use App\Models\User;
use App\Notifications\WelcomeUser;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Laravel\Socialite\Contracts\Provider;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\User as SocialiteUser;
use Mockery;
use Tests\TestCase;

class GoogleLoginTest extends TestCase
{
    use LazilyRefreshDatabase;

    private function fakeGoogleUser(array $overrides = []): void
    {
        $googleUser = (new SocialiteUser)->map(array_merge([
            'id' => 'google-123',
            'name' => 'Budi Google',
            'email' => 'budi@example.test',
        ], $overrides));
        $googleUser->user = ['email_verified' => $overrides['email_verified'] ?? true];

        $provider = Mockery::mock(Provider::class);
        $provider->shouldReceive('user')->andReturn($googleUser);

        Socialite::shouldReceive('driver')->with('google')->andReturn($provider);
    }

    public function test_login_page_has_a_google_button(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee(route('redirect.google'), false);
    }

    public function test_new_google_user_is_created_as_customer_and_logged_in(): void
    {
        $this->fakeGoogleUser();

        $this->get(route('google.callback'))->assertRedirect(route('customer.home'));

        $user = User::query()->where('email', 'budi@example.test')->firstOrFail();
        $this->assertSame('google-123', $user->google_id);
        $this->assertSame('pelanggan', $user->role);
        $this->assertNotNull($user->email_verified_at);
        $this->assertAuthenticatedAs($user);
    }

    public function test_existing_user_with_same_email_is_linked_instead_of_duplicated(): void
    {
        $admin = User::factory()->create(['email' => 'budi@example.test', 'role' => 'admin']);
        $this->fakeGoogleUser();

        $this->get(route('google.callback'))->assertRedirect(route('admin.dashboard'));

        $this->assertSame(1, User::query()->count());
        $this->assertSame('google-123', $admin->fresh()->google_id);
        $this->assertAuthenticatedAs($admin);
    }

    public function test_unverified_google_email_is_rejected(): void
    {
        $this->fakeGoogleUser(['email_verified' => false]);

        $this->get(route('google.callback'))
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('email');

        $this->assertGuest();
        $this->assertSame(0, User::query()->count());
    }

    public function test_failed_google_exchange_returns_to_login_with_an_error(): void
    {
        $provider = Mockery::mock(Provider::class);
        $provider->shouldReceive('user')->andThrow(new \Laravel\Socialite\Two\InvalidStateException);
        Socialite::shouldReceive('driver')->with('google')->andReturn($provider);

        $this->get(route('google.callback'))
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_new_google_user_receives_the_welcome_email(): void
    {
        Notification::fake();
        $this->fakeGoogleUser();

        $this->get(route('google.callback'));

        Notification::assertSentTo(User::query()->firstOrFail(), WelcomeUser::class);
    }

    public function test_existing_user_logging_in_with_google_does_not_receive_a_welcome_email(): void
    {
        Notification::fake();
        User::factory()->create(['email' => 'budi@example.test']);
        $this->fakeGoogleUser();

        $this->get(route('google.callback'));

        Notification::assertNothingSent();
    }

    public function test_cancelled_google_consent_returns_to_login_with_an_error(): void
    {
        $this->get(route('google.callback', ['error' => 'access_denied']))
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_google_redirect_from_a_different_host_is_moved_to_the_app_url_host(): void
    {
        config(['app.url' => 'http://localhost:8000']);

        $this->get('http://127.0.0.1:8000/auth/redirect-google')
            ->assertRedirect('http://localhost:8000/auth/redirect-google');
    }
}
