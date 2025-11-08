<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('peminjaman', function (Blueprint $table) {
            $table->unsignedTinyInteger('saran_hari')->nullable()->after('denda');
            $table->text('catatan_saran')->nullable()->after('saran_hari');
        });
    }

    public function down(): void
    {
        Schema::table('peminjaman', function (Blueprint $table) {
            $table->dropColumn(['saran_hari', 'catatan_saran']);
        });
    }
};
