<?php

namespace App\Http\Controllers;

use App\Models\JenisCokelat;
use Illuminate\Contracts\View\View;

class GuestController extends Controller
{
    public function index(): View
    {
        $jenisCokelat = JenisCokelat::query()
            ->with('varian')
            ->latest()
            ->get();

        return view('guest.home', compact('jenisCokelat'));
    }
}
