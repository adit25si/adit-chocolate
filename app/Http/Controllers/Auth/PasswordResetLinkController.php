<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Throwable;

class PasswordResetLinkController extends Controller
{
    public function create(): View
    {
        return view('auth.forgot-password');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => ['required', 'email'],
        ]);

        try {
            $status = Password::sendResetLink($request->only('email'));
        } catch (Throwable $exception) {
            // Mis. SMTP tidak bisa dihubungi: tampilkan pesan, jangan error 500.
            report($exception);

            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => 'Email belum bisa dikirim saat ini. Silakan coba lagi beberapa saat lagi.']);
        }

        if ($status === Password::RESET_THROTTLED) {
            return back()->withErrors([
                'email' => 'Terlalu banyak permintaan. Silakan coba kembali beberapa saat lagi.',
            ]);
        }

        return back()->with(
            'status',
            'Jika email terdaftar, tautan reset password telah dikirim. Silakan periksa kotak masuk (dan folder spam) Anda.',
        );
    }
}
