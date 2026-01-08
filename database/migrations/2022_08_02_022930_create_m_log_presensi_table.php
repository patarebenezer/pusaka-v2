<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('m_log_presensi', function (Blueprint $table) {
            $table->id();
            $table->string('nip');
            $table->dateTime('masuk')
                  ->nullable()
                  ->default(now());
            $table->dateTime('keluar')
                  ->nullable();
            $table->string('keterangan')
                  ->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('m_log_presensi');
    }
};
