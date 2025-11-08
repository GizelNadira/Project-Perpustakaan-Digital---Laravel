<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Perluas enum status agar mendukung alur: pending -> approved/rejected -> return_requested -> returned
        // Sertakan juga nilai lama untuk kompatibilitas: dipinjam, dikembalikan, terlambat
        DB::statement("ALTER TABLE `peminjaman` MODIFY `status` ENUM('pending','approved','rejected','return_requested','returned','dipinjam','dikembalikan','terlambat') NOT NULL DEFAULT 'pending'");
    }

    public function down(): void
    {
        // Kembalikan ke enum lama (sesuaikan default ke 'dipinjam')
        DB::statement("ALTER TABLE `peminjaman` MODIFY `status` ENUM('dipinjam','dikembalikan','terlambat') NOT NULL DEFAULT 'dipinjam'");
    }
};
