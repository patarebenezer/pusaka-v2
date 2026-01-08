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
        Schema::create('pelatihans', function (Blueprint $table) {
            $table->id();
            $table->longText('nama_pelatihan');
            $table->longText('penyelenggara');
            $table->date('tanggal_mulai_daftar');
            $table->date('tanggal_akhir_daftar');
            $table->date('tanggal_mulai_pelaksanaan');
            $table->date('tanggal_akhir_pelaksanaan');
            $table->enum('jenis', ['DARING', 'LURING', 'BLENDED']);
            $table->string('target');
            $table->integer('kuota');
            $table->boolean('is_publish')->default(false);
            $table->longText('tempat')->nullable();
            $table->longText('deskripsi')->nullable();
            $table->longText('thumbnail')->nullable();
            $table->longText('file_url')->nullable();
            $table->longText('registration_url')->nullable();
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
        Schema::dropIfExists('pelatihans');
    }
};
