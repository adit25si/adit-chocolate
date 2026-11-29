<?php

namespace Tests\Feature;

use App\Models\JenisCokelat;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class JenisCokelatControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_chocolate_type_can_be_created_listed_updated_and_deleted_with_its_variants(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'admin']));

        $this->post(route('jenis-cokelat.store'), [
            'nama_jenis' => 'Dark Chocolate',
            'deskripsi' => 'Cokelat dengan kakao tinggi',
        ])
            ->assertRedirect(route('jenis-cokelat.index'))
            ->assertSessionHas('success', 'Jenis cokelat berhasil ditambahkan!');

        $jenis = JenisCokelat::query()->where('nama_jenis', 'Dark Chocolate')->firstOrFail();
        $varian = $jenis->varian()->create([
            'nama_varian' => '70 Persen',
            'harga' => '12500.00',
            'stok' => 7,
        ]);

        $this->assertDatabaseHas('jenis_cokelat', [
            'id' => $jenis->id,
            'nama_jenis' => 'Dark Chocolate',
        ]);
        $this->assertDatabaseHas('varian_cokelat', [
            'id' => $varian->id,
            'jenis_cokelat_id' => $jenis->id,
            'nama_varian' => '70 Persen',
        ]);
        $this->assertSame($jenis->id, $varian->jenisCokelat->id);

        $this->get(route('jenis-cokelat.index'))
            ->assertOk()
            ->assertSee('Dark Chocolate');
        $this->get(route('jenis-cokelat.edit', $jenis))
            ->assertOk()
            ->assertSee('Dark Chocolate');

        $this->put(route('jenis-cokelat.update', $jenis), [
            'nama_jenis' => 'Milk Chocolate',
            'deskripsi' => 'Cokelat susu',
        ])
            ->assertRedirect(route('jenis-cokelat.index'))
            ->assertSessionHas('success', 'Jenis cokelat berhasil diperbarui!');

        $this->assertDatabaseHas('jenis_cokelat', [
            'id' => $jenis->id,
            'nama_jenis' => 'Milk Chocolate',
        ]);

        $this->delete(route('jenis-cokelat.destroy', $jenis))
            ->assertRedirect(route('jenis-cokelat.index'))
            ->assertSessionHas('success', 'Jenis cokelat berhasil dihapus!');

        $this->assertDatabaseMissing('jenis_cokelat', ['id' => $jenis->id]);
        $this->assertDatabaseMissing('varian_cokelat', ['id' => $varian->id]);
    }

    public function test_chocolate_type_rejects_missing_name_without_creating_a_record(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'admin']));

        $this->from(route('jenis-cokelat.create'))
            ->post(route('jenis-cokelat.store'), [
                'deskripsi' => 'Tanpa nama',
            ])
            ->assertRedirect(route('jenis-cokelat.create'))
            ->assertSessionHasErrors('nama_jenis');

        $this->assertDatabaseCount('jenis_cokelat', 0);
    }
}
