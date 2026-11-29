<?php

namespace App\Http\Controllers;

use App\Models\JenisCokelat;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class JenisCokelatController extends Controller
{
    public function index(): View
    {
        $jenis = JenisCokelat::latest()->get();

        return view('admin.jenis-cokelat.index', compact('jenis'));
    }

    public function create(): View
    {
        return view('admin.jenis-cokelat.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_jenis' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
        ]);

        JenisCokelat::create($validated);

        return redirect()->route('jenis-cokelat.index')
            ->with('success', 'Jenis cokelat berhasil ditambahkan!');
    }

    public function edit(JenisCokelat $jenis_cokelat): View
    {
        return view('admin.jenis-cokelat.edit', [
            'jenis' => $jenis_cokelat,
        ]);
    }

    public function update(Request $request, JenisCokelat $jenis_cokelat): RedirectResponse
    {
        $validated = $request->validate([
            'nama_jenis' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
        ]);

        $jenis_cokelat->update($validated);

        return redirect()->route('jenis-cokelat.index')
            ->with('success', 'Jenis cokelat berhasil diperbarui!');
    }

    public function destroy(JenisCokelat $jenis_cokelat): RedirectResponse
    {
        $jenis_cokelat->delete();

        return redirect()->route('jenis-cokelat.index')
            ->with('success', 'Jenis cokelat berhasil dihapus!');
    }
}
