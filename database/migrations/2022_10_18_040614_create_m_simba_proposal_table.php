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
        Schema::create('m_simba_proposal', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_pengajuan')->nullable();
            $table->date('tanggal_pengajuan')->nullable();
            $table->string('status')->nullable();
            $table->string('nspp')->nullable();
            $table->string('pencairan_di')->nullable();
            $table->string('nama_tahap_pusat')->nullable();
            $table->string('tgl_buka_pusat')->nullable();
            $table->string('tgl_tutup_pusat')->nullable();
            $table->string('batas_tanggal_verifikasi_pusat')->nullable();
            $table->string('batas_tanggal_revisi_pusat')->nullable();
            $table->string('nama_tahap_provinsi')->nullable();
            $table->string('tgl_buka_provinsi')->nullable();
            $table->string('tgl_tutup_provinsi')->nullable();
            $table->string('batas_tanggal_verifikasi_provinsi')->nullable();
            $table->string('batas_tanggal_revisi_provinsi')->nullable();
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
        Schema::dropIfExists('m_simba_proposal');
    }
};
