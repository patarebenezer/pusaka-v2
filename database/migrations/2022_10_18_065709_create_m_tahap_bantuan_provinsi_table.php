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
        Schema::create('m_simba_tahap_bantuan_provinsi', function (Blueprint $table) {
            $table->id();
            $table->integer('bantuan_provinsi_id')->nullable();
            $table->string('nama_tahap')->nullable();
            $table->string('tgl_buka')->nullable();
            $table->string('tgl_tutup')->nullable();
            $table->string('batas_tanggal_verifikasi')->nullable();
            $table->string('batas_tanggal_revisi')->nullable();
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
        Schema::dropIfExists('m_simba_tahap_bantuan_provinsi');
    }
};
