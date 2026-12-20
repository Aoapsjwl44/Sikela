<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class BendaharaNotification extends Notification
{
    use Queueable;

    public function __construct(
        private readonly string $judul,
        private readonly string $pesan,
        private readonly ?string $kategori = null,
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(object $notifiable): array
    {
        $data = [
            'judul' => $this->judul,
            'pesan' => $this->pesan,
        ];

        if ($this->kategori !== null) {
            $data['kategori'] = $this->kategori;
        }

        return $data;
    }
}
