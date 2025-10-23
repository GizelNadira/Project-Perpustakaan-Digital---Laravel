<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddAdminFieldsToPeminjaman extends Migration
{
    public function up()
    {
        Schema::table('peminjaman', function (Blueprint $table) {
            if (!Schema::hasColumn('peminjaman','status')) {
                $table->string('status')->default('pending'); // pending, approved, return_requested, returned, rejected
            }
            if (!Schema::hasColumn('peminjaman','denda')) {
                $table->decimal('denda', 10,2)->default(0);
            }
            if (!Schema::hasColumn('peminjaman','approved_by')) {
                $table->unsignedBigInteger('approved_by')->nullable();
            }
            if (!Schema::hasColumn('peminjaman','jatuh_tempo')) {
                $table->date('jatuh_tempo')->nullable();
            }
        });
    }

    public function down()
    {
        Schema::table('peminjaman', function (Blueprint $table) {
            $table->dropColumn(['status','denda','approved_by','jatuh_tempo']);
        });
    }
}
