<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddMissingColumnsToPeminjamanTable extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('peminjaman', function (Blueprint $table) {
            $table->unsignedBigInteger('id_user')->after('id');
            $table->unsignedBigInteger('id_buku')->after('id_user');
            $table->date('tgl_pinjam')->nullable()->after('id_buku');
            $table->date('jatuh_tempo')->nullable()->after('tgl_pinjam');
            $table->date('tgl_kembali_expected')->nullable()->after('jatuh_tempo');
            $table->date('tgl_kembali')->nullable()->after('tgl_kembali_expected');
            $table->enum('status', ['dipinjam', 'dikembalikan', 'terlambat'])->default('dipinjam')->after('tgl_kembali');
            $table->decimal('denda', 10, 2)->default(0)->after('status');

            $table->foreign('id_user')->references('id')->on('users');
            $table->foreign('id_buku')->references('id_buku')->on('bukus');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('peminjaman', function (Blueprint $table) {
            $table->dropForeign(['id_user']);
            $table->dropForeign(['id_buku']);
            $table->dropColumn(['id_user', 'id_buku', 'tgl_pinjam', 'jatuh_tempo', 'tgl_kembali_expected', 'tgl_kembali', 'status', 'denda']);
        });
    }
}
