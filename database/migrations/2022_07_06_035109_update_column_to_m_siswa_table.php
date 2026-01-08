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
        Schema::table('m_siswa', function (Blueprint $table) {
            $table->integer('lembaga_id')->nullable(true)->change();
            $table->string('nik')->nullable(true)->change();
            $table->renameColumn('nama','nama_siswa')->nullable(true)->change();
            $table->string('jenis_kelamin')->nullable(true)->change();
            $table->date('tanggal_lahir')->nullable(true)->change();
            $table->string('alamat')->nullable(true)->change();
            $table->text('siswa_id')->after('lembaga_id');
            $table->string('pp_nsm')->after('siswa_id')->nullable();
            $table->string('nama_lembaga')->nullable();
            $table->string('nisn')->after('nik')->nullable();
            $table->string('no_hp_siswa')->after('alamat')->nullable();
            $table->string('kelas')->nullable();
            $table->string('telp_ayah')->nullable();
            $table->string('tempat_lahir')->before('tanggal_lahir')->nullable();
            $table->string('nama_ibu')->nullable();
            $table->string('nama_ayah')->nullable();
            $table->string('nama_wali')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('m_siswa', function (Blueprint $table) {
            //
        });
    }
};
