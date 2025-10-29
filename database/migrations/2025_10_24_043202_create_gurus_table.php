<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateGurusTable extends Migration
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
        // Implement creation logic if you have it, e.g. Schema::create('gurus', function (Blueprint $table) { ... });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('gurus');
    }
}
