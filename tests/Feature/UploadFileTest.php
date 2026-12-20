<?php

namespace Tests\Feature;

use App\Models\Produk;
use App\Models\ProdukGambar;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class UploadFileTest extends TestCase
{
    use LazilyRefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
    }

    private function admin(): User
    {
        return User::factory()->create(['role' => 'admin']);
    }

    private function produkPayload(array $overrides = []): array
    {
        return array_merge([
            'nama_produk' => 'Dark Chocolate',
            'harga' => 25000,
            'stok' => 50,
            'deskripsi' => 'Enak',
        ], $overrides);
    }

    // ---------- Single upload: foto profil ----------

    public function test_user_can_upload_a_profile_photo(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('profile.photo.update'), ['foto_profil' => UploadedFile::fake()->image('foto.jpg')])
            ->assertRedirect()
            ->assertSessionHas('status');

        $user->refresh();
        $this->assertNotNull($user->foto_profil);
        $this->assertStringStartsWith('foto-profil/', $user->foto_profil);
        Storage::disk('public')->assertExists($user->foto_profil);
    }

    public function test_uploading_a_new_profile_photo_deletes_the_old_file(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->post(route('profile.photo.update'), ['foto_profil' => UploadedFile::fake()->image('a.jpg')]);
        $oldPath = $user->fresh()->foto_profil;

        $this->actingAs($user)->post(route('profile.photo.update'), ['foto_profil' => UploadedFile::fake()->image('b.png')]);

        $newPath = $user->fresh()->foto_profil;
        $this->assertNotSame($oldPath, $newPath);
        Storage::disk('public')->assertMissing($oldPath);
        Storage::disk('public')->assertExists($newPath);
    }

    public function test_profile_photo_must_be_an_image_within_the_size_limit(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->from(route('profile.edit'))
            ->post(route('profile.photo.update'), ['foto_profil' => UploadedFile::fake()->create('dokumen.pdf', 10, 'application/pdf')])
            ->assertRedirect(route('profile.edit'))
            ->assertSessionHasErrors('foto_profil');

        $this->actingAs($user)
            ->post(route('profile.photo.update'), ['foto_profil' => UploadedFile::fake()->image('besar.jpg')->size(3000)])
            ->assertSessionHasErrors('foto_profil');

        $this->assertNull($user->fresh()->foto_profil);
    }

    public function test_user_can_delete_their_profile_photo(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->post(route('profile.photo.update'), ['foto_profil' => UploadedFile::fake()->image('a.jpg')]);
        $path = $user->fresh()->foto_profil;

        $this->actingAs($user)->delete(route('profile.photo.destroy'))->assertRedirect();

        $this->assertNull($user->fresh()->foto_profil);
        Storage::disk('public')->assertMissing($path);
    }

    public function test_profile_page_requires_login_and_renders_for_customers(): void
    {
        $this->get(route('profile.edit'))->assertRedirect(route('login'));

        $this->actingAs(User::factory()->create())
            ->get(route('profile.edit'))
            ->assertOk()
            ->assertSee('Profil Saya');
    }

    public function test_admin_can_set_and_remove_a_users_photo_from_the_user_form(): void
    {
        Notification::fake();
        $admin = $this->admin();

        $this->actingAs($admin)->post(route('users.store'), [
            'name' => 'Budi',
            'email' => 'budi@example.test',
            'password' => 'Chocolate123',
            'password_confirmation' => 'Chocolate123',
            'foto_profil' => UploadedFile::fake()->image('budi.jpg'),
        ])->assertRedirect(route('users.index'));

        $user = User::query()->where('email', 'budi@example.test')->firstOrFail();
        Storage::disk('public')->assertExists($user->foto_profil);
        $path = $user->foto_profil;

        $this->actingAs($admin)->put(route('users.update', $user), [
            'name' => 'Budi',
            'email' => 'budi@example.test',
            'hapus_foto' => '1',
        ])->assertRedirect(route('users.index'));

        $this->assertNull($user->fresh()->foto_profil);
        Storage::disk('public')->assertMissing($path);
    }

    // ---------- Multiple upload: gambar produk ----------

    public function test_admin_can_upload_multiple_images_for_a_product(): void
    {
        $this->actingAs($this->admin())->post(route('produk.store'), $this->produkPayload([
            'gambar' => [
                UploadedFile::fake()->image('satu.jpg'),
                UploadedFile::fake()->image('dua.png'),
                UploadedFile::fake()->image('tiga.webp'),
            ],
        ]))->assertRedirect(route('produk.index'));

        $produk = Produk::query()->firstOrFail();
        $this->assertCount(3, $produk->gambar);

        foreach ($produk->gambar as $gambar) {
            Storage::disk('public')->assertExists($gambar->path);
        }
    }

    public function test_product_can_still_be_saved_without_images(): void
    {
        $this->actingAs($this->admin())
            ->post(route('produk.store'), $this->produkPayload())
            ->assertRedirect(route('produk.index'));

        $this->assertCount(0, Produk::query()->firstOrFail()->gambar);
    }

    public function test_product_images_must_be_valid_images(): void
    {
        $this->actingAs($this->admin())
            ->from(route('produk.create'))
            ->post(route('produk.store'), $this->produkPayload([
                'gambar' => [UploadedFile::fake()->create('virus.pdf', 10, 'application/pdf')],
            ]))
            ->assertRedirect(route('produk.create'))
            ->assertSessionHasErrors('gambar.0');

        $this->assertSame(0, Produk::query()->count());
    }

    public function test_admin_can_add_and_remove_images_when_editing_a_product(): void
    {
        $admin = $this->admin();
        $produk = Produk::create($this->produkPayload());
        Storage::disk('public')->put('produk/lama-1.jpg', 'x');
        Storage::disk('public')->put('produk/lama-2.jpg', 'x');
        $hapus = $produk->gambar()->create(['path' => 'produk/lama-1.jpg']);
        $tetap = $produk->gambar()->create(['path' => 'produk/lama-2.jpg']);

        $this->actingAs($admin)->put(route('produk.update', $produk->id), $this->produkPayload([
            'hapus_gambar' => [$hapus->id],
            'gambar' => [UploadedFile::fake()->image('baru.jpg')],
        ]))->assertRedirect(route('produk.index'));

        $produk->refresh();
        $this->assertCount(2, $produk->gambar);
        $this->assertDatabaseMissing('produk_gambar', ['id' => $hapus->id]);
        $this->assertDatabaseHas('produk_gambar', ['id' => $tetap->id]);
        Storage::disk('public')->assertMissing('produk/lama-1.jpg');
        Storage::disk('public')->assertExists('produk/lama-2.jpg');
    }

    public function test_an_image_of_another_product_cannot_be_deleted(): void
    {
        $admin = $this->admin();
        $produkA = Produk::create($this->produkPayload());
        $produkB = Produk::create($this->produkPayload(['nama_produk' => 'Milk Chocolate']));
        Storage::disk('public')->put('produk/milik-b.jpg', 'x');
        $gambarB = $produkB->gambar()->create(['path' => 'produk/milik-b.jpg']);

        $this->actingAs($admin)->put(route('produk.update', $produkA->id), $this->produkPayload([
            'hapus_gambar' => [$gambarB->id],
        ]));

        $this->assertDatabaseHas('produk_gambar', ['id' => $gambarB->id]);
        Storage::disk('public')->assertExists('produk/milik-b.jpg');
    }

    public function test_deleting_a_product_removes_its_image_files(): void
    {
        $produk = Produk::create($this->produkPayload());
        Storage::disk('public')->put('produk/hapus.jpg', 'x');
        $produk->gambar()->create(['path' => 'produk/hapus.jpg']);

        $this->actingAs($this->admin())->delete(route('produk.destroy', $produk->id))->assertRedirect(route('produk.index'));

        Storage::disk('public')->assertMissing('produk/hapus.jpg');
        $this->assertSame(0, ProdukGambar::query()->count());
    }

    public function test_customers_cannot_upload_product_images(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'pelanggan']))
            ->post(route('produk.store'), $this->produkPayload([
                'gambar' => [UploadedFile::fake()->image('a.jpg')],
            ]))
            ->assertForbidden();

        $this->assertSame(0, ProdukGambar::query()->count());
    }

    public function test_admin_product_pages_render_with_images(): void
    {
        $admin = $this->admin();
        $produk = Produk::create($this->produkPayload());
        $produk->gambar()->create(['path' => 'produk/tampil.jpg']);

        $this->actingAs($admin)->get(route('produk.index'))->assertOk()->assertSee('produk/tampil.jpg', false);
        $this->actingAs($admin)->get(route('produk.edit', $produk->id))->assertOk()->assertSee('produk/tampil.jpg', false);
        $this->actingAs($admin)->get(route('produk.create'))->assertOk()->assertSee('multiple', false);
    }

    public function test_guest_home_shows_products_with_their_images(): void
    {
        $produk = Produk::create($this->produkPayload(['nama_produk' => 'Praline Spesial', 'harga' => 32000]));
        $produk->gambar()->create(['path' => 'produk/praline-1.jpg']);
        $produk->gambar()->create(['path' => 'produk/praline-2.jpg']);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Praline Spesial')
            ->assertSee('Rp 32.000')
            ->assertSee('storage/produk/praline-1.jpg', false)
            ->assertSee('storage/produk/praline-2.jpg', false);
    }
}
