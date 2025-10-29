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
        // Implement creation logic if you have it, e.g. Schema::create('laporan_peminjaman', function (Blueprint $table) { ... });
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
