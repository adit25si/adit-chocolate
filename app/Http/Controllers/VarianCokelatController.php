<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class VarianCokelatController extends Controller
{
    public function index(): View
    {
        $varian = DB::table('varian_cokelat')
            ->join('jenis_cokelat', 'varian_cokelat.jenis_cokelat_id', '=', 'jenis_cokelat.id')
            ->select('varian_cokelat.*', 'jenis_cokelat.nama_jenis')
            ->latest('varian_cokelat.created_at')
            ->get();

        return view('admin.varian-cokelat.index', compact('varian'));
    }

    public function create(): View
    {
        $jenis = DB::table('jenis_cokelat')->get();

        return view('admin.varian-cokelat.create', compact('jenis'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'jenis_cokelat_id' => [
                'required',
                Rule::exists('jenis_cokelat', 'id'),
            ],
            'nama_varian' => 'required|string|max:255',
            'harga' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
        ]);

        DB::table('varian_cokelat')->insert([
            ...$validated,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('varian-cokelat.index')
            ->with('success', 'Varian cokelat berhasil ditambahkan!');
    }

    public function edit(int $id): View
    {
        $varian = DB::table('varian_cokelat')->where('id', $id)->first();
        abort_if(! $varian, 404);

        $jenis = DB::table('jenis_cokelat')->get();

        return view('admin.varian-cokelat.edit', compact('varian', 'jenis'));
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        abort_if(! DB::table('varian_cokelat')->where('id', $id)->exists(), 404);

        $validated = $request->validate([
            'jenis_cokelat_id' => [
                'required',
                Rule::exists('jenis_cokelat', 'id'),
            ],
            'nama_varian' => 'required|string|max:255',
            'harga' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
        ]);

        DB::table('varian_cokelat')->where('id', $id)->update([
            ...$validated,
            'updated_at' => now(),
        ]);

        return redirect()->route('varian-cokelat.index')
            ->with('success', 'Varian cokelat berhasil diperbarui!');
    }

    public function destroy(int $id): RedirectResponse
    {
        $deleted = DB::table('varian_cokelat')->where('id', $id)->delete();

        abort_if($deleted === 0, 404);

        return redirect()->route('varian-cokelat.index')
            ->with('success', 'Varian cokelat berhasil dihapus!');
    }
}
