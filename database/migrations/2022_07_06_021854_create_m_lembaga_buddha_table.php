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
        Schema::create('m_lembaga_buddha', function (Blueprint $table) {
            $table->id();
            $table->integer('provinsi_id');
            $table->integer('kabupaten_id')->nullable();
            $table->string('no_registrasi')->nullable();
            $table->string('nama_lembaga');
            $table->string('ketua')->nullable();
            $table->string('tahun_berdiri')->nullable();
            $table->text('alamat');
            $table->string('tgl_penerbitan')->nullable();
            $table->integer('bulan')->nullable();
            $table->bigInteger('tahun')->nullable();
            $table->string('jenis_lembaga');
            $table->string('status')->nullable();
            $table->string('status_badan_hukum')->nullable();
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
        Schema::dropIfExists('m_lembaga_buddha');
    }
};
