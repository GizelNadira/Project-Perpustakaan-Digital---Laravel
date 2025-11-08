<?php
namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;
use App\Models\Buku;

class LoanApproved extends Notification
{
    use Queueable;

    public function __construct(public int $peminjamanId, public Buku $buku, public string $jatuhTempo)
    {
    }

    public function via(object $notifiable): array
    {
        $channels = ['database'];
        $email = $notifiable->email ?? null;
        if (is_string($email) && filter_var(trim($email), FILTER_VALIDATE_EMAIL)) {
            $channels[] = 'mail';
        }
        return $channels;
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Peminjaman Disetujui: '.$this->buku->judul_buku)
            ->greeting('Halo, '.$notifiable->name)
            ->line('Pengajuan peminjaman Anda telah disetujui.')
            ->line('Judul: '.$this->buku->judul_buku)
            ->line('Kode: '.$this->buku->kode_buku)
            ->line('Jatuh tempo: '.$this->jatuhTempo)
            ->action('Lihat Buku', url('/siswa/buku/'.$this->buku->id_buku))
            ->line('Selamat membaca!');
    }

    public function toArray(object $notifiable): array
    {
        return [
            'title' => 'Peminjaman Disetujui',
            'message' => 'Buku "'.$this->buku->judul_buku.'" disetujui. Jatuh tempo: '.$this->jatuhTempo,
            'link' => url('/siswa/buku/'.$this->buku->id_buku),
            'peminjaman_id' => $this->peminjamanId,
        ];
    }
}
