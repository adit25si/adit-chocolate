<?php

namespace Tests\Feature;

use App\Models\JenisCokelat;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class GuestControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_guest_home_shows_chocolate_types_and_their_variants(): void
    {
        $jenisWithVarian = JenisCokelat::query()->create([
            'nama_jenis' => 'Dark Chocolate',
            'deskripsi' => 'Kakao pilihan',
        ]);
        JenisCokelat::query()->create([
            'nama_jenis' => 'White Chocolate',
            'deskripsi' => null,
        ]);
        $jenisWithVarian->varian()->create([
            'nama_varian' => '70 Persen',
            'harga' => '12500.00',
            'stok' => 7,
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Logo Adit Chocolate')
            ->assertSee('Dark Chocolate')
            ->assertSee('70 Persen')
            ->assertSee('Rp 12.500')
            ->assertSee('Stok: 7')
            ->assertSee('White Chocolate')
            ->assertSee('Belum ada varian tersedia.');
    }

    public function test_guest_home_shows_an_empty_state_when_no_chocolate_types_exist(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Data jenis dan varian cokelat belum tersedia.');
    }
}
