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
        Schema::create('m_lembaga', function (Blueprint $table) {
            $table->id();
            $table->integer('jenis_lembaga_id');
            $table->integer('direktorat_id');
            $table->integer('ditjen_id');
            $table->integer('agama_id');
            $table->integer('provinsi_id');
            $table->integer('kabupaten_id');
            $table->string('npsn');
            $table->string('kode_pt');
            $table->string('nama_lembaga');
            $table->string('status_lembaga');
            $table->string('akreditasi');
            $table->date('tanggal_berdiri');
            $table->string('nomor_sk_lembaga');
            $table->date('tanggal_sk_lembaga');
            $table->string('alamat');
            $table->string('kode_pos');
            $table->string('telepon');
            $table->string('fax');
            $table->string('email');
            $table->string('latitude');
            $table->string('longitude');
            $table->string('nama_pimpinan');
            $table->integer('jml_pendidik');
            $table->integer('jml_siswa');
            $table->integer('jml_siswa_mukim');
            $table->integer('jml_siswa_tidak_mukim');
            $table->string('potensi_ekonomi');
            $table->string('potensi_keagmaan');
            $table->string('sumber_listrik');
            $table->string('provider_internet');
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
        Schema::dropIfExists('m_lembaga');
    }
};
