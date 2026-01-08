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
        Schema::table('m_lembaga', function (Blueprint $table) {
            $table->integer('jenis_lembaga_id')->nullable(true)->change();
            $table->integer('direktorat_id')->nullable(true)->change();
            $table->integer('ditjen_id')->nullable(true)->change();
            $table->integer('kabupaten_id')->nullable(true)->change();
            $table->string('npsn')->nullable(true)->change();
            $table->string('kode_pt')->nullable(true)->change();
            $table->string('nama_lembaga')->nullable(true)->change();
            $table->string('status_lembaga')->nullable(true)->change();
            $table->string('akreditasi')->nullable(true)->change();
            $table->date('tanggal_berdiri')->nullable(true)->change();
            $table->string('nomor_sk_lembaga')->nullable(true)->change();
            $table->date('tanggal_sk_lembaga')->nullable(true)->change();
            $table->string('alamat')->nullable(true)->change();
            $table->string('kode_pos')->nullable(true)->change();
            $table->string('telepon')->nullable(true)->change();
            $table->string('fax')->nullable(true)->change();
            $table->string('email')->nullable(true)->change();
            $table->string('latitude')->nullable(true)->change();
            $table->string('longitude')->nullable(true)->change();
            $table->string('nama_pimpinan')->nullable(true)->change();
            $table->integer('jml_pendidik')->nullable(true)->change();
            $table->integer('jml_siswa')->nullable(true)->change();
            $table->integer('jml_siswa_mukim')->nullable(true)->change();
            $table->integer('jml_siswa_tidak_mukim')->nullable(true)->change();
            $table->string('potensi_ekonomi')->nullable(true)->change();
            $table->string('potensi_keagamaan')->nullable(true)->change();
            $table->string('sumber_listrik')->nullable(true)->change();
            $table->string('provider_internet')->nullable(true)->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('m_lembaga', function (Blueprint $table) {
            //
        });
    }
};
