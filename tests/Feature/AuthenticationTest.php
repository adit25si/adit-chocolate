<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_registration_form_has_no_role_selector(): void
    {
        $this->get(route('register'))
            ->assertOk()
            ->assertSee('name="name"', false)
            ->assertSee('name="email"', false)
            ->assertSee('name="password_confirmation"', false)
            ->assertDontSee('name="role"', false);
    }

    public function test_registration_creates_a_customer_and_logs_them_in(): void
    {
        $response = $this->post(route('register.store'), [
            'name' => 'Pelanggan Baru',
            'email' => 'pelanggan@example.test',
            'password' => 'Chocolate123',
            'password_confirmation' => 'Chocolate123',
            'role' => 'admin',
        ]);

        $user = User::query()->where('email', 'pelanggan@example.test')->firstOrFail();

        $response->assertRedirect(route('customer.home'));
        $this->assertAuthenticatedAs($user);
        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'role' => 'pelanggan',
        ]);
        $this->assertTrue(Hash::check('Chocolate123', $user->password));

        $this->get(route('customer.home'))
            ->assertOk()
            ->assertSee('Pelanggan Baru')
            ->assertSee('Pelanggan');
    }

    public function test_registration_rejects_duplicate_email_and_mismatched_passwords(): void
    {
        User::factory()->create(['email' => 'pelanggan@example.test']);

        $this->from(route('register'))
            ->post(route('register.store'), [
                'name' => 'Pelanggan Baru',
                'email' => 'pelanggan@example.test',
                'password' => 'Chocolate123',
                'password_confirmation' => 'Different123',
            ])
            ->assertRedirect(route('register'))
            ->assertSessionHasErrors(['email', 'password']);

        $this->assertDatabaseCount('users', 1);
        $this->assertGuest();
    }

    public function test_admin_login_redirects_to_dashboard_and_shows_admin_identity(): void
    {
        $admin = User::factory()->create([
            'name' => 'Administrator',
            'email' => 'admin@example.test',
            'password' => Hash::make('admin-password'),
            'role' => 'admin',
        ]);

        $this->get(route('login'));
        $sessionIdBeforeLogin = $this->app['session']->driver()->getId();

        $response = $this->post(route('login.store'), [
            'email' => 'admin@example.test',
            'password' => 'admin-password',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($admin);
        $this->assertNotSame($sessionIdBeforeLogin, $this->app['session']->driver()->getId());
        $this->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Administrator')
            ->assertSee('Admin');
    }

    public function test_login_rejects_an_incorrect_password(): void
    {
        User::factory()->create([
            'email' => 'pelanggan@example.test',
            'password' => Hash::make('correct-password'),
        ]);

        $this->from(route('login'))
            ->post(route('login.store'), [
                'email' => 'pelanggan@example.test',
                'password' => 'incorrect-password',
            ])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_logout_invalidates_authentication_and_protected_dashboard_access(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $dashboard = $this->actingAs($admin)->get(route('admin.dashboard'));

        $dashboard->assertOk()->assertHeader('Cache-Control');
        $this->assertStringContainsString(
            'no-store',
            $dashboard->baseResponse->headers->get('Cache-Control'),
        );

        $this->post(route('logout'))
            ->assertRedirect(route('login'))
            ->assertSessionHas('status', 'Anda berhasil logout.');

        $this->assertGuest();
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
    }

    public function test_guests_are_redirected_and_customers_are_forbidden_from_admin_routes(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));

        $customer = User::factory()->create(['role' => 'pelanggan']);

        $this->actingAs($customer)
            ->get(route('admin.dashboard'))
            ->assertForbidden();

        $this->get(route('produk.index'))->assertForbidden();
    }

    public function test_admin_is_forbidden_from_the_customer_only_home(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->get(route('customer.home'))
            ->assertForbidden();
    }

    public function test_database_seeder_creates_one_admin_across_repeated_runs(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->seed(DatabaseSeeder::class);

        $admin = User::query()->where('email', 'admin@aditchocolate.com')->firstOrFail();

        $this->assertDatabaseCount('users', 2);
        $this->assertSame('Administrator', $admin->name);
        $this->assertSame('admin', $admin->role);
        $this->assertTrue(Hash::check('Admin123!', $admin->password));
    }
}
