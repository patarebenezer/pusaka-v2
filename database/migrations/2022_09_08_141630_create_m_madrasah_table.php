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
        Schema::create('m_madrasah', function (Blueprint $table) {
            $table->id();
            $table->string('status')->nullable(true);
            $table->string('level_id')->nullable(true);
            $table->string('nama')->nullable(true);
            $table->string('nsm')->nullable(true);
            $table->string('npsn')->nullable(true);
            $table->integer('propinsi_id')->nullable(true);
            $table->integer('kota_id')->nullable(true);
            $table->integer('kecamatan_id')->nullable(true);
            $table->integer('desa_id')->nullable(true);
            $table->text('alamat')->nullable(true);
            $table->string('kodepos')->nullable(true);
            $table->string('rt')->nullable(true);
            $table->string('rw')->nullable(true);
            $table->string('tgl_berdiri')->nullable(true);
            $table->date('piagam_tgl')->nullable(true);
            $table->string('piagam_no')->nullable(true);
            $table->string('gpslat')->nullable(true);
            $table->string('gpslon')->nullable(true);
            $table->string('website')->nullable(true);
            $table->string('email')->nullable(true);
            $table->string('telepon')->nullable(true);
            $table->integer('tmmadrasah_id')->nullable(true);
            $table->datetime('perubahan')->nullable(true);
            $table->integer('instansi_id')->nullable(true);
            $table->string('layanan')->nullable(true);
            $table->integer('status_lembaga')->default(0)->nullable(true);
            $table->string('last_sync')->nullable(true);
            $table->string('tanggal_terbit_npsn')->nullable(true);
            $table->string('status_npsn')->nullable(true);
            $table->string('status_datetime_npsn')->nullable(true);
            $table->string('rejection_reason_npsn')->nullable(true);
            $table->string('diinput_pusat')->default(0)->nullable(true);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('m_madrasah');
    }
};
