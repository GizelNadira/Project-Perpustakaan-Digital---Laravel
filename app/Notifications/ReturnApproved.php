<?php
namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;
use App\Models\Buku;

class ReturnApproved extends Notification
{
    use Queueable;

    public function __construct(public int $peminjamanId, public Buku $buku, public string $tanggalKembali)
    {
    }

    public function via(object $notifiable): array
    {
        return ['database','mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Pengembalian Disetujui: '.$this->buku->judul_buku)
            ->greeting('Halo, '.$notifiable->name)
            ->line('Pengembalian buku Anda telah disetujui.')
            ->line('Judul: '.$this->buku->judul_buku)
            ->line('Kode: '.$this->buku->kode_buku)
            ->line('Tanggal kembali: '.$this->tanggalKembali)
            ->action('Lihat Riwayat', url('/siswa/riwayat'));
    }

    public function toArray(object $notifiable): array
    {
        return [
            'title' => 'Pengembalian Disetujui',
            'message' => 'Pengembalian "'.$this->buku->judul_buku.'" disetujui pada '.$this->tanggalKembali,
            'link' => url('/siswa/riwayat'),
            'peminjaman_id' => $this->peminjamanId,
        ];
    }
}
