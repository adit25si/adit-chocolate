<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Notifications\WelcomeUser;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Throwable;

class UserController extends Controller
{
    private const FOTO_RULES = ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'];

    // Menampilkan semua User
    public function index(): View
    {
        $users = User::latest()->get();

        return view('admin.users.index', compact('users'));
    }

    public function show(User $user): View
    {
        return view('admin.users.show', compact('user'));
    }

    // Menampilkan form tambah User
    public function create(): View
    {
        return view('admin.users.create');
    }

    // Menyimpan User baru
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'foto_profil' => self::FOTO_RULES,
        ]);

        $data['password'] = Hash::make($data['password']);

        if ($request->hasFile('foto_profil')) {
            $data['foto_profil'] = $request->file('foto_profil')->store('foto-profil', 'public');
        } else {
            unset($data['foto_profil']);
        }

        $user = User::create($data);

        // Kirim email selamat datang + link reset password ke user baru.
        // Kegagalan SMTP tidak boleh menggagalkan penyimpanan user.
        try {
            $user->notify(new WelcomeUser);
        } catch (Throwable $exception) {
            report($exception);
        }

        return redirect()
            ->route('users.index')
            ->with('success', 'User berhasil ditambahkan!');
    }

    // Menampilkan form edit User
    public function edit(User $user): View
    {
        return view('admin.users.edit', compact('user'));
    }

    // Memperbarui data User
    public function update(Request $request, User $user): RedirectResponse
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'password' => 'nullable|string|min:8|confirmed',
            'foto_profil' => self::FOTO_RULES,
            'hapus_foto' => 'nullable|boolean',
        ]);

        if (! empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        $oldPhoto = $user->foto_profil;
        unset($data['foto_profil'], $data['hapus_foto']);

        if ($request->hasFile('foto_profil')) {
            $data['foto_profil'] = $request->file('foto_profil')->store('foto-profil', 'public');
        } elseif ($request->boolean('hapus_foto')) {
            $data['foto_profil'] = null;
        }

        $user->update($data);

        if ($oldPhoto && array_key_exists('foto_profil', $data)) {
            Storage::disk('public')->delete($oldPhoto);
        }

        return redirect()
            ->route('users.index')
            ->with('success', 'User berhasil diperbarui!');
    }

    // Menghapus User
    public function destroy(User $user): RedirectResponse
    {
        if ($user->foto_profil) {
            Storage::disk('public')->delete($user->foto_profil);
        }

        $user->delete();

        return redirect()
            ->route('users.index')
            ->with('success', 'User berhasil dihapus!');
    }
}
