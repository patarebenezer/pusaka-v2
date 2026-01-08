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
        Schema::create('m_lembaga_pendidikan_buddha', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('nama_lembaga');
            $table->string('nama_pj_lembaga')->nullable();
            $table->string('hp')->nullable();
            $table->string('phone')->nullable();
            $table->integer('provinsi_id')->nullable();
            $table->integer('kabupaten_id')->nullable();
            $table->integer('kecamatan_id')->nullable();
            $table->integer('kelurahan_id')->nullable();
            $table->text('alamat');
            $table->string('email');
            $table->string('jenis_pendidikan')->nullable();
            $table->string('jenis_lembaga')->nullable();
            $table->string('status_lembaga')->nullable();
            $table->date('tanggal_berdiri')->nullable();
            $table->string('path_akta_notaris')->nullable();
            $table->string('path_ad_art')->nullable();
            $table->string('path_kurikulum')->nullable();
            $table->string('path_daftar_pendidik')->nullable();
            $table->string('path_calon_kepsek')->nullable();
            $table->string('path_tenaga_kependidikan')->nullable();
            $table->string('path_sarpras')->nullable();
            $table->string('path_foto')->nullable();

            $table->integer('status_akta_notaris')->default(0);
            $table->integer('status_ad_art')->default(0);
            $table->integer('status_kurikulum')->default(0);
            $table->integer('status_daftar_pendidik')->default(0);
            $table->integer('status_calon_kepsek')->default(0);
            $table->integer('status_tenaga_kependidikan')->default(0);  
            $table->integer('status_sarpras')->default(0);
            $table->integer('status_foto')->default(0);

            $table->timestamps();

            $table->double('latitude')->nullable();
            $table->double('longitude')->nullable();
            $table->string('nama_badan_penyelenggara')->nullable();
            $table->string('nama_yayasan')->nullable();
            $table->string('no_ijop')->nullable();
            $table->string('no_statistik')->nullable();
            $table->string('nomor_piagam')->nullable();
            $table->integer('tahun_terbit')->nullable();
            $table->integer('tahun_akhir')->nullable();
            $table->date('tanggal_terbit')->nullable();
            $table->date('tanggal_akhir')->nullable();
            $table->string('alamat_badan_penyelenggara')->nullable();
            $table->enum('jenis_pengajuan_awal', ['Baru', 'Perpanjangan'])->default('Perpanjangan');
            $table->string('tahun_berdiri')->nullable();
            $table->string('no_telepon_lembaga')->nullable();
            $table->string('nama_kepala_lembaga')->nullable();
            $table->string('path_izop_terakhir')->nullable();

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('m_lembaga_pendidikan_buddha');
    }
};
