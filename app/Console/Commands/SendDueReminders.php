<?php
namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Peminjaman;
use App\Models\User;
use App\Models\Buku;
use App\Notifications\DueReminder;
use Carbon\Carbon;

class SendDueReminders extends Command
{
    protected $signature = 'perpus:send-due-reminders';
    protected $description = 'Kirim pengingat H-1 untuk peminjaman yang akan jatuh tempo besok';

    public function handle(): int
    {
        $tomorrow = Carbon::tomorrow()->toDateString();
        $peminjaman = Peminjaman::where('status', 'approved')
            ->whereDate('jatuh_tempo', $tomorrow)
            ->get();

        $count = 0;
        foreach ($peminjaman as $p) {
            $user = User::find($p->id_user);
            $buku = Buku::where('id_buku', $p->id_buku)->first();
            if ($user && $buku) {
                $user->notify(new DueReminder($p->id, $buku, $p->jatuh_tempo));
                $count++;
            }
        }

        $this->info("Pengingat terkirim: {$count}");
        return self::SUCCESS;
    }
}
