<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UserControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_admin_can_manage_users_without_assigning_role_from_request(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin);

        $this->post(route('users.store'), [
            'name' => 'Pelanggan Baru',
            'email' => 'pelanggan@example.test',
            'password' => 'Chocolate123',
            'password_confirmation' => 'Chocolate123',
            'role' => 'admin',
        ])->assertRedirect(route('users.index'));

        $user = User::query()->where('email', 'pelanggan@example.test')->firstOrFail();

        $this->assertSame('pelanggan', $user->role);
        $this->assertTrue(Hash::check('Chocolate123', $user->password));
        $this->get(route('users.index'))
            ->assertOk()
            ->assertSee('Data Pengguna')
            ->assertSee('pelanggan@example.test')
            ->assertSee('Pelanggan');
        $this->get(route('users.show', $user))
            ->assertOk()
            ->assertSee('Detail Pengguna')
            ->assertSee('Pelanggan');
        $this->get(route('users.edit', $user))
            ->assertOk()
            ->assertSee('Edit Pengguna')
            ->assertSee('pelanggan@example.test');

        $this->put(route('users.update', $user), [
            'name' => 'Pelanggan Diperbarui',
            'email' => 'pelanggan@example.test',
            'password' => '',
            'password_confirmation' => '',
            'role' => 'admin',
        ])->assertRedirect(route('users.index'));

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'Pelanggan Diperbarui',
            'role' => 'pelanggan',
        ]);

        $this->delete(route('users.destroy', $user))
            ->assertRedirect(route('users.index'));

        $this->assertDatabaseMissing('users', ['id' => $user->id]);
    }
}
