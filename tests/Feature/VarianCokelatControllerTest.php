<?php

namespace Tests\Feature;

use App\Models\JenisCokelat;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class VarianCokelatControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_chocolate_variant_can_be_created_listed_updated_and_deleted(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'admin']));

        $jenis = JenisCokelat::query()->create([
            'nama_jenis' => 'Dark Chocolate',
            'deskripsi' => null,
        ]);

        $this->post(route('varian-cokelat.store'), [
            'jenis_cokelat_id' => $jenis->id,
            'nama_varian' => '70 Persen',
            'harga' => '12500.50',
            'stok' => 7,
        ])
            ->assertRedirect(route('varian-cokelat.index'))
            ->assertSessionHas('success', 'Varian cokelat berhasil ditambahkan!');

        $varianId = DB::table('varian_cokelat')
            ->where('nama_varian', '70 Persen')
            ->value('id');

        $this->assertNotNull($varianId);
        $this->assertDatabaseHas('varian_cokelat', [
            'id' => $varianId,
            'jenis_cokelat_id' => $jenis->id,
            'nama_varian' => '70 Persen',
            'harga' => '12500.50',
            'stok' => 7,
        ]);
        $this->get(route('varian-cokelat.index'))
            ->assertOk()
            ->assertSee('Dark Chocolate')
            ->assertSee('70 Persen');
        $this->get(route('varian-cokelat.edit', $varianId))
            ->assertOk()
            ->assertSee('70 Persen');

        $this->put(route('varian-cokelat.update', $varianId), [
            'jenis_cokelat_id' => $jenis->id,
            'nama_varian' => '85 Persen',
            'harga' => '15000.75',
            'stok' => 9,
        ])
            ->assertRedirect(route('varian-cokelat.index'))
            ->assertSessionHas('success', 'Varian cokelat berhasil diperbarui!');

        $this->assertDatabaseHas('varian_cokelat', [
            'id' => $varianId,
            'nama_varian' => '85 Persen',
            'harga' => '15000.75',
            'stok' => 9,
        ]);

        $this->delete(route('varian-cokelat.destroy', $varianId))
            ->assertRedirect(route('varian-cokelat.index'))
            ->assertSessionHas('success', 'Varian cokelat berhasil dihapus!');

        $this->assertDatabaseMissing('varian_cokelat', ['id' => $varianId]);
    }

    public function test_chocolate_variant_rejects_a_nonexistent_type(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'admin']));

        $this->from(route('varian-cokelat.create'))
            ->post(route('varian-cokelat.store'), [
                'jenis_cokelat_id' => 999,
                'nama_varian' => 'Orphan Variant',
                'harga' => '10000',
                'stok' => 2,
            ])
            ->assertRedirect(route('varian-cokelat.create'))
            ->assertSessionHasErrors('jenis_cokelat_id');

        $this->assertDatabaseCount('varian_cokelat', 0);
    }

    public function test_update_and_delete_return_not_found_for_missing_variant(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'admin']));

        $this->put(route('varian-cokelat.update', 999), [])
            ->assertNotFound();

        $this->delete(route('varian-cokelat.destroy', 999))
            ->assertNotFound();
    }
}
