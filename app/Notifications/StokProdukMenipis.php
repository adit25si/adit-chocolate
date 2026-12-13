<?php

namespace App\Notifications;

use App\Models\Produk;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/**
 * Peringatan untuk admin ketika stok sebuah produk cokelat sudah menipis.
 */
class StokProdukMenipis extends Notification
{
    public function __construct(public Produk $produk)
    {
        //
    }

    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $message = (new MailMessage)
            ->subject('Stok Menipis: '.$this->produk->nama_produk)
            ->greeting('Halo, '.$notifiable->name.'!')
            ->line('Stok produk berikut sudah menipis dan perlu segera diisi ulang.')
            ->line('Produk: '.$this->produk->nama_produk)
            ->line('Sisa stok: '.$this->produk->stok)
            ->line('Batas minimum stok: '.Produk::BATAS_STOK_MENIPIS);

        if ($this->produk->stok === 0) {
            $message->line('Stok produk ini sudah HABIS.');
        }

        return $message
            ->action('Kelola Produk', route('produk.edit', $this->produk->id))
            ->salutation('Salam, Sistem Adit Chocolate');
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'produk_id' => $this->produk->id,
            'nama_produk' => $this->produk->nama_produk,
            'stok' => $this->produk->stok,
        ];
    }
}
