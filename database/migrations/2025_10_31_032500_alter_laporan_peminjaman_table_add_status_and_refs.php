<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('laporan_peminjaman', function (Blueprint $table) {
            if (!Schema::hasColumn('laporan_peminjaman', 'id_peminjaman')) {
                $table->unsignedBigInteger('id_peminjaman')->nullable()->after('id_buku');
            }
            if (!Schema::hasColumn('laporan_peminjaman', 'status')) {
                $table->enum('status', ['pending','approved','rejected','return_requested','returned','dipinjam','dikembalikan','terlambat'])->default('pending')->after('tanggal_kembali');
            }
            // Allow nulls for pending entries
            DB::statement('ALTER TABLE `laporan_peminjaman` MODIFY `tanggal_pinjam` DATE NULL');
            DB::statement('ALTER TABLE `laporan_peminjaman` MODIFY `tanggal_kembali` DATE NULL');
        });

        // Add foreign key constraints if not existing
        Schema::table('laporan_peminjaman', function (Blueprint $table) {
            if (!Schema::hasColumn('laporan_peminjaman', 'id_peminjaman')) return;
            $table->foreign('id_peminjaman')->references('id')->on('peminjaman')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('laporan_peminjaman', function (Blueprint $table) {
            if (Schema::hasColumn('laporan_peminjaman', 'id_peminjaman')) {
                $table->dropForeign(['id_peminjaman']);
                $table->dropColumn('id_peminjaman');
            }
            if (Schema::hasColumn('laporan_peminjaman', 'status')) {
                $table->dropColumn('status');
            }
        });
        // Revert nullability (best-effort, set NOT NULL with default to today)
        DB::statement('ALTER TABLE `laporan_peminjaman` MODIFY `tanggal_pinjam` DATE NOT NULL');
        DB::statement('ALTER TABLE `laporan_peminjaman` MODIFY `tanggal_kembali` DATE NOT NULL');
    }
};
