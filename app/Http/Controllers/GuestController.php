<?php

namespace App\Http\Controllers;

use App\Models\JenisCokelat;
use App\Models\Produk;
use Illuminate\Contracts\View\View;

class GuestController extends Controller
{
    public function index(): View
    {
        $jenisCokelat = JenisCokelat::query()
            ->with('varian')
            ->latest()
            ->get();

        $produk = Produk::query()
            ->with('gambar')
            ->latest()
            ->get();

        return view('guest.home', compact('jenisCokelat', 'produk'));
    }
}
