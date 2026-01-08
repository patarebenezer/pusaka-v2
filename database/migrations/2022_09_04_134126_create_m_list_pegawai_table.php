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
        Schema::create('m_list_pegawai', function (Blueprint $table) {
            $table->id();
            $table->string('nip');
            $table->string('nip_baru')->nullable(true);
            $table->string('nama')->nullable(true);
            $table->string('nama_lengkap')->nullable(true);
            $table->string('agama')->nullable(true);
            $table->string('tempat_lahir')->nullable(true);
            $table->string('tanggal_lahir')->nullable(true);
            $table->integer('jenis_kelamin')->nullable(true);
            $table->string('pendidikan')->nullable(true);
            $table->string('kode_level_jabatan')->nullable(true);
            $table->string('level_jabatan')->nullable(true);
            $table->string('pangkat')->nullable(true);
            $table->string('gol_ruang')->nullable(true);
            $table->string('tmt_cpns')->nullable(true);
            $table->string('tmt_pangkat')->nullable(true);
            $table->string('masakerja_tahun')->nullable(true);
            $table->string('masakerja_bulan')->nullable(true);
            $table->string('tipe_jabatan')->nullable(true);
            $table->string('kode_jabatan')->nullable(true);
            $table->string('tampil_jabatan')->nullable(true);
            $table->string('tmt_jabatan')->nullable(true);
            $table->string('kode_satker_1')->nullable(true);
            $table->string('satker_1')->nullable(true);
            $table->string('kode_satker_2')->nullable(true);
            $table->string('satker_2')->nullable(true);
            $table->string('kode_satker_3')->nullable(true);
            $table->string('satker_3')->nullable(true);
            $table->string('kode_satker_4')->nullable(true);
            $table->string('satker_4')->nullable(true);
            $table->string('kode_satker_5')->nullable(true);
            $table->string('satker_5')->nullable(true);
            $table->string('satuan_kerja')->nullable(true);
            $table->string('status_kawin')->nullable(true);
            $table->string('alamat_1')->nullable(true);
            $table->string('alamat_2')->nullable(true);
            $table->string('telepon')->nullable(true);
            $table->integer('kabupaten_id')->nullable(true);
            $table->integer('provinsi_id')->nullable(true);
            $table->string('kode_pos')->nullable(true);
            $table->string('kode_lokasi')->nullable(true);
            $table->string('kode_pangkat')->nullable(true);
            $table->string('no_hp')->nullable(true);
            $table->string('email')->nullable(true);
            $table->string('tmt_pangkat_yad')->nullable(true);
            $table->string('tmt_kgb_yad')->nullable(true);
            $table->string('tmt_pensiun')->nullable(true);
            $table->string('kode_kua')->nullable(true);
            $table->string('nsm')->nullable(true);
            $table->string('npsn')->nullable(true);
            $table->string('status_pegawai')->nullable(true);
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
        Schema::dropIfExists('m_list_pegawai');
    }
};
