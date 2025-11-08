<?php
namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;
use App\Models\Buku;

class DueReminder extends Notification
{
    use Queueable;

    public function __construct(public int $peminjamanId, public Buku $buku, public string $jatuhTempo)
    {
    }

    public function via(object $notifiable): array
    {
        return ['database','mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Pengingat Jatuh Tempo Besok: '.$this->buku->judul_buku)
            ->greeting('Halo, '.$notifiable->name)
            ->line('Ini adalah pengingat bahwa jatuh tempo peminjaman buku Anda adalah besok.')
            ->line('Judul: '.$this->buku->judul_buku)
            ->line('Kode: '.$this->buku->kode_buku)
            ->line('Jatuh tempo: '.$this->jatuhTempo)
            ->action('Lihat Detail', url('/siswa/buku/'.$this->buku->id_buku));
    }

    public function toArray(object $notifiable): array
    {
        return [
            'title' => 'Pengingat Jatuh Tempo',
            'message' => 'Buku "'.$this->buku->judul_buku.'" jatuh tempo pada '.$this->jatuhTempo,
            'link' => url('/siswa/buku/'.$this->buku->id_buku),
            'peminjaman_id' => $this->peminjamanId,
        ];
    }
}
