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
        Schema::create('m_rekap_bantuan', function (Blueprint $table) {
            $table->id();
            $table->string('id_lembaga')->nullable();
            $table->string('nama_lembaga')->nullable();
            $table->string('alamat')->nullable();
            $table->string('jenis_bantuan')->nullable();
            $table->string('total_bantuan')->nullable();
            $table->integer('provinsi_id')->nullable();
            $table->integer('kabupaten_id')->nullable();
            $table->string('email')->nullable();
            $table->string('tlp_lembaga')->nullable();
            $table->string('tahun_anggaran')->nullable();
            $table->string('kategori_bantuan')->nullable();
            $table->integer('agama_id')->nullable();
            $table->string('thumbnail')->nullable();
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
        Schema::dropIfExists('m_rekap_bantuan');
    }
};
