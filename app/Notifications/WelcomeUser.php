<?php

namespace App\Notifications;

use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Password;

/**
 * Email selamat datang setelah registrasi, berisi tautan reset password
 * agar pengguna dapat menentukan sendiri password akunnya.
 */
class WelcomeUser extends Notification
{
    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $token = Password::broker()->createToken($notifiable);

        $resetUrl = route('password.reset', [
            'token' => $token,
            'email' => $notifiable->getEmailForPasswordReset(),
        ]);

        $expireMinutes = (int) config('auth.passwords.'.config('auth.defaults.passwords').'.expire');

        return (new MailMessage)
            ->subject('Selamat Datang di Adit Chocolate, '.$notifiable->name.'!')
            ->greeting('Halo, '.$notifiable->name.'!')
            ->line('Akun Anda berhasil dibuat di Adit Chocolate.')
            ->line('Nama: '.$notifiable->name)
            ->line('Email: '.$notifiable->email)
            ->line('Jika Anda ingin mengatur ulang password, gunakan tombol di bawah ini.')
            ->action('Reset Password', $resetUrl)
            ->line('Tautan ini berlaku selama '.$expireMinutes.' menit.')
            ->line('Jika Anda tidak merasa mendaftar, abaikan email ini.')
            ->salutation('Salam, Adit Chocolate');
    }
}
