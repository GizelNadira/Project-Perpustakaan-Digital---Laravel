<?php
namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;
use App\Models\Buku;

class LoanRejected extends Notification
{
    use Queueable;

    public function __construct(public int $peminjamanId, public Buku $buku)
    {
    }

    public function via(object $notifiable): array
    {
        return ['database','mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Peminjaman Ditolak: '.$this->buku->judul_buku)
            ->greeting('Halo, '.$notifiable->name)
            ->line('Mohon maaf, pengajuan peminjaman Anda ditolak.')
            ->line('Judul: '.$this->buku->judul_buku)
            ->line('Kode: '.$this->buku->kode_buku)
            ->line('Silakan ajukan kembali atau hubungi admin untuk detail.');
    }

    public function toArray(object $notifiable): array
    {
        return [
            'title' => 'Peminjaman Ditolak',
            'message' => 'Buku "'.$this->buku->judul_buku.'" ditolak.',
            'link' => url('/siswa/katalog'),
            'peminjaman_id' => $this->peminjamanId,
        ];
    }
}
