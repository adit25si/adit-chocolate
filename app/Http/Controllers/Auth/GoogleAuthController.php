<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Notifications\WelcomeUser;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\InvalidStateException;
use Symfony\Component\HttpFoundation\RedirectResponse as SymfonyRedirectResponse;
use Throwable;

class GoogleAuthController extends Controller
{
    public function redirectToGoogle(Request $request): SymfonyRedirectResponse
    {
        // Cookie session untuk "state" OAuth terikat ke host. Jika aplikasi dibuka lewat
        // 127.0.0.1 padahal Redirect URI memakai localhost, callback selalu gagal dengan
        // InvalidStateException. Arahkan dulu ke host yang sama dengan APP_URL.
        $appUrl = rtrim((string) config('app.url'), '/');
        $appHost = parse_url($appUrl, PHP_URL_HOST);

        if ($appHost && $request->getHost() !== $appHost) {
            return redirect()->to($appUrl.route('redirect.google', [], false));
        }

        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback(Request $request): RedirectResponse
    {
        // Pengguna menekan "Batal"/menolak izin di halaman Google.
        if ($request->filled('error')) {
            return $this->failed('Login dengan Google dibatalkan.');
        }

        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (Throwable $exception) {
            Log::error('Login Google gagal: '.$exception::class.' - '.$exception->getMessage());

            return $this->failed($this->describeFailure($exception));
        }

        $email = $googleUser->getEmail();
        $emailVerified = filter_var($googleUser->user['email_verified'] ?? false, FILTER_VALIDATE_BOOLEAN);

        if (! $email || ! $emailVerified) {
            return $this->failed('Akun Google Anda tidak memiliki email yang terverifikasi.');
        }

        $user = User::query()->where('google_id', $googleUser->getId())->first()
            ?? User::query()->where('email', $email)->first();

        if ($user === null) {
            $user = new User([
                'name' => $googleUser->getName() ?: $email,
                'email' => $email,
                // Akun Google tidak memakai password; isi acak agar kolom tetap terisi.
                'password' => Str::random(40),
                'role' => 'pelanggan',
            ]);
            $user->email_verified_at = now();
        }

        $user->google_id = $googleUser->getId();
        $user->save();

        if (! in_array($user->role, ['admin', 'pelanggan'], true)) {
            return $this->failed('Akun ini tidak memiliki role yang diizinkan.');
        }

        if ($user->wasRecentlyCreated) {
            // Kegagalan SMTP tidak boleh menggagalkan login.
            try {
                $user->notify(new WelcomeUser);
            } catch (Throwable $exception) {
                report($exception);
            }
        }

        Auth::login($user, true);
        $request->session()->regenerate();

        return redirect()->route($user->role === 'admin' ? 'admin.dashboard' : 'customer.home');
    }

    /**
     * Pesan error yang mengarahkan ke penyebab sebenarnya.
     * Detail teknis hanya ditampilkan saat APP_DEBUG=true.
     */
    private function describeFailure(Throwable $exception): string
    {
        $googleResponse = '';
        if (method_exists($exception, 'getResponse') && $exception->getResponse() !== null) {
            $body = json_decode((string) $exception->getResponse()->getBody(), true);
            $googleResponse = is_array($body)
                ? trim(($body['error'] ?? '').' '.($body['error_description'] ?? ''))
                : '';
        }

        $message = match (true) {
            $exception instanceof InvalidStateException => 'Sesi login tidak cocok. Buka aplikasi lewat http://localhost:8000 (sama dengan Redirect URI), bukan 127.0.0.1, lalu coba lagi.',
            $googleResponse !== '' => 'Google menolak permintaan login ('.$googleResponse.').',
            str_contains($exception->getMessage(), 'cURL error 60') => 'Sertifikat SSL PHP belum terpasang (cURL error 60). Atur curl.cainfo di php.ini.',
            default => 'Login dengan Google gagal. Silakan coba lagi.',
        };

        if (config('app.debug')) {
            $message .= ' ['.class_basename($exception).': '.Str::limit($exception->getMessage(), 250).']';
        }

        return $message;
    }

    private function failed(string $message): RedirectResponse
    {
        return redirect()->route('login')->withErrors(['email' => $message]);
    }
}
