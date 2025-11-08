<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLaporanPeminjamanTable extends Migration
{
    /**
     * Run the migrations.
     *
     * Placeholder migration. Implement schema details if known.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('laporan_peminjaman', function (Blueprint $table) {
            $table->id('id_laporan');
            $table->unsignedBigInteger('id_user');
            $table->unsignedBigInteger('id_buku');
            $table->date('tanggal_pinjam');
            $table->date('tanggal_kembali');
            $table->decimal('denda', 10, 2)->default(0);
            $table->text('keterangan')->nullable();
            $table->timestamps();

            $table->foreign('id_user')->references('id')->on('users');
            $table->foreign('id_buku')->references('id_buku')->on('bukus');
        });
    }

    /**
     * Reverse the migrations.
     *
     * IMPORTANT: down() drops the dependent table so that 'peminjaman' can be dropped later.
     *
     * @return void
     */
    public function down()
    {
        // Drop the dependent table first so foreign key constraints won't block dropping 'peminjaman'.
        Schema::dropIfExists('laporan_peminjaman');
    }
}
