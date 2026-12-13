<?php

namespace Tests\Feature;

use App\Models\Produk;
use App\Models\User;
use App\Notifications\StokProdukMenipis;
use App\Notifications\WelcomeUser;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class EmailNotificationTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_registration_sends_welcome_email_with_reset_password_link(): void
    {
        Notification::fake();

        $this->post(route('register.store'), [
            'name' => 'Pelanggan Baru',
            'email' => 'baru@example.test',
            'password' => 'Chocolate123',
            'password_confirmation' => 'Chocolate123',
        ])->assertRedirect(route('customer.home'));

        $user = User::query()->where('email', 'baru@example.test')->firstOrFail();
        Notification::assertSentTo($user, WelcomeUser::class);
    }

    public function test_welcome_email_contains_a_working_reset_password_url(): void
    {
        $user = User::factory()->create(['email' => 'baru@example.test']);

        $mail = (new WelcomeUser)->toMail($user);

        $this->assertSame('Reset Password', $mail->actionText);
        $this->assertStringStartsWith(url('/reset-password/'), $mail->actionUrl);
        $this->assertStringContainsString('email=baru%40example.test', $mail->actionUrl);
    }

    public function test_low_stock_product_notifies_all_admins_only(): void
    {
        Notification::fake();
        $admins = User::factory()->count(2)->create(['role' => 'admin']);
        $customer = User::factory()->create(['role' => 'pelanggan']);

        $this->actingAs($admins[0])->post(route('produk.store'), [
            'nama_produk' => 'Dark Chocolate 70%',
            'harga' => 25000,
            'stok' => Produk::BATAS_STOK_MENIPIS,
        ])->assertRedirect(route('produk.index'));

        Notification::assertSentTo($admins, StokProdukMenipis::class);
        Notification::assertNotSentTo($customer, StokProdukMenipis::class);
    }

    public function test_enough_stock_does_not_send_a_notification(): void
    {
        Notification::fake();
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)->post(route('produk.store'), [
            'nama_produk' => 'Milk Chocolate',
            'harga' => 20000,
            'stok' => Produk::BATAS_STOK_MENIPIS + 1,
        ]);

        Notification::assertNothingSent();
    }

    public function test_updating_other_fields_of_a_low_stock_product_does_not_resend(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $produk = Produk::create(['nama_produk' => 'Praline', 'harga' => 30000, 'stok' => 3]);
        Notification::fake();

        $this->actingAs($admin)->put(route('produk.update', $produk->id), [
            'nama_produk' => 'Praline Premium',
            'harga' => 32000,
            'stok' => 3,
        ]);

        Notification::assertNothingSent();
        $this->actingAs($admin)->put(route('produk.update', $produk->id), [
            'nama_produk' => 'Praline Premium',
            'harga' => 32000,
            'stok' => 1,
        ]);
        Notification::assertSentTo($admin, StokProdukMenipis::class);
    }

    public function test_admin_creating_a_user_sends_the_welcome_email(): void
    {
        Notification::fake();
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)->post(route('users.store'), [
            'name' => 'User Dari Admin',
            'email' => 'dibuat.admin@example.test',
            'password' => 'Chocolate123',
            'password_confirmation' => 'Chocolate123',
        ])->assertRedirect(route('users.index'));

        $user = User::query()->where('email', 'dibuat.admin@example.test')->firstOrFail();
        Notification::assertSentTo($user, WelcomeUser::class);
    }
}
