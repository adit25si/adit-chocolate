<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\User;
use App\Notifications\StokProdukMenipis;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Throwable;

class ProdukController extends Controller
{
    private const FIELDS = [
        ['name' => 'nama_produk', 'label' => 'Nama Produk', 'type' => 'text', 'required' => true],
        ['name' => 'harga', 'label' => 'Harga (Rp)', 'type' => 'number', 'required' => true, 'step' => '0.01', 'min' => '0'],
        ['name' => 'stok', 'label' => 'Stok', 'type' => 'number', 'required' => true, 'step' => '1', 'min' => '0'],
        ['name' => 'deskripsi', 'label' => 'Deskripsi', 'type' => 'textarea'],
        ['name' => 'gambar', 'label' => 'Gambar Produk', 'type' => 'files'],
    ];

    private const PESAN_VALIDASI = [
        'gambar.max' => 'Maksimal 10 gambar sekali upload.',
        'gambar.*.image' => 'Setiap file harus berupa gambar.',
        'gambar.*.mimes' => 'Format gambar harus jpg, jpeg, png, atau webp.',
        'gambar.*.max' => 'Ukuran tiap gambar maksimal 2 MB.',
    ];

    public function index(): View
    {
        return view('admin.master.index', [
            'title' => 'Data Produk',
            'resource' => 'produk',
            'columns' => [
                ['name' => 'nama_produk', 'label' => 'Nama Produk'],
                ['name' => 'harga', 'label' => 'Harga', 'type' => 'currency'],
                ['name' => 'stok', 'label' => 'Stok'],
                ['name' => 'deskripsi', 'label' => 'Deskripsi'],
                ['name' => 'gambar', 'label' => 'Gambar', 'type' => 'images'],
            ],
            'items' => Produk::with('gambar')->latest()->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.master.form', [
            'title' => 'Produk',
            'resource' => 'produk',
            'item' => null,
            'fields' => self::FIELDS,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nama_produk' => ['required', 'string', 'max:255'],
            'harga' => ['required', 'numeric', 'min:0', 'max:9999999999.99'],
            'stok' => ['required', 'integer', 'min:0', 'max:4294967295'],
            'deskripsi' => ['nullable', 'string'],
            'gambar' => ['nullable', 'array', 'max:10'],
            'gambar.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'hapus_gambar' => ['nullable', 'array'],
            'hapus_gambar.*' => ['integer'],
        ], self::PESAN_VALIDASI);

        $produk = Produk::create(Arr::except($data, ['gambar', 'hapus_gambar']));
        $this->storeImages($produk, $request);

        return redirect()
            ->route('produk.index')
            ->with('success', 'Data produk berhasil ditambahkan.'.$this->notifyAdminsIfStockIsLow($produk));
    }

    public function edit(string $id): View
    {
        return view('admin.master.form', [
            'title' => 'Produk',
            'resource' => 'produk',
            'item' => Produk::with('gambar')->findOrFail($id),
            'fields' => self::FIELDS,
        ]);
    }

    public function update(Request $request, string $id): RedirectResponse
    {
        $produk = Produk::findOrFail($id);
        $data = $request->validate([
            'nama_produk' => ['required', 'string', 'max:255'],
            'harga' => ['required', 'numeric', 'min:0', 'max:9999999999.99'],
            'stok' => ['required', 'integer', 'min:0', 'max:4294967295'],
            'deskripsi' => ['nullable', 'string'],
            'gambar' => ['nullable', 'array', 'max:10'],
            'gambar.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'hapus_gambar' => ['nullable', 'array'],
            'hapus_gambar.*' => ['integer'],
        ], self::PESAN_VALIDASI);

        $produk->update(Arr::except($data, ['gambar', 'hapus_gambar']));
        $this->deleteImages($produk, $request->input('hapus_gambar', []));
        $this->storeImages($produk, $request);

        return redirect()
            ->route('produk.index')
            ->with('success', 'Data produk berhasil diperbarui.'.$this->notifyAdminsIfStockIsLow($produk));
    }

    public function destroy(string $id): RedirectResponse
    {
        $produk = Produk::with('gambar')->findOrFail($id);

        foreach ($produk->gambar as $gambar) {
            Storage::disk('public')->delete($gambar->path);
        }

        $produk->delete();

        return redirect()
            ->route('produk.index')
            ->with('success', 'Data produk berhasil dihapus.');
    }

    /**
     * Kondisi custom: kirim email ke seluruh admin saat stok produk menipis
     * (stok baru dibuat/berubah dan <= Produk::BATAS_STOK_MENIPIS).
     * Mengembalikan teks tambahan untuk pesan sukses, atau string kosong.
     */
    private function notifyAdminsIfStockIsLow(Produk $produk): string
    {
        $stockJustChanged = $produk->wasRecentlyCreated || $produk->wasChanged('stok');

        if (! $stockJustChanged || $produk->stok > Produk::BATAS_STOK_MENIPIS) {
            return '';
        }

        try {
            $admins = User::query()->where('role', 'admin')->get();

            Notification::send($admins, new StokProdukMenipis($produk));
        } catch (Throwable $exception) {
            report($exception);

            return '';
        }

        return ' Peringatan stok menipis telah dikirim ke admin.';
    }

    /**
     * Upload multiple file: simpan setiap gambar ke disk public dan catat di tabel produk_gambar.
     */
    private function storeImages(Produk $produk, Request $request): void
    {
        foreach ($request->file('gambar', []) as $file) {
            $produk->gambar()->create([
                'path' => $file->store('produk', 'public'),
            ]);
        }
    }

    /**
     * @param  array<int, int|string>  $ids
     */
    private function deleteImages(Produk $produk, array $ids): void
    {
        if ($ids === []) {
            return;
        }

        // Hanya gambar milik produk ini yang boleh dihapus.
        foreach ($produk->gambar()->whereIn('id', $ids)->get() as $gambar) {
            Storage::disk('public')->delete($gambar->path);
            $gambar->delete();
        }
    }
}
