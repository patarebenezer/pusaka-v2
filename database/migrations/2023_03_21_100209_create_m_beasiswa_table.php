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
        Schema::create('m_beasiswa', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('jenis_lembaga_id')->nullable()->index();
            $table->unsignedBigInteger('direktorat_id')->nullable()->index();
            $table->unsignedBigInteger('ditjen_id')->nullable()->index();
            $table->unsignedBigInteger('satker_id')->nullable()->index();
            $table->unsignedBigInteger('agama_id')->nullable()->index();
            $table->string('tahun', 4);
            $table->longText('penyelenggara');
            $table->longText('nama_bantuan');
            $table->boolean('status_publish');
            $table->string('target_penerima_bantuan')->nullable();
            $table->date('tanggal_pembukaan');
            $table->date('tanggal_penutupan');
            $table->string('jenis_beasiswa');
            $table->integer('kuota_penerima')->nullable();
            $table->longText('deskripsi')->nullable();
            $table->string('thumbnail')->nullable();
            $table->string('registration_url')->nullable();
            $table->string('file_url')->nullable();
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
        Schema::dropIfExists('m_beasiswa');
    }
};
