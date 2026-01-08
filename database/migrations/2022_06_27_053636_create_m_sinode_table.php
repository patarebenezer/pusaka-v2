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
        Schema::create('m_sinode', function (Blueprint $table) {
            $table->id();
            $table->string('nama_sinode');
            $table->integer('provinsi_id')->nullable();
            $table->integer('kabupaten_id')->nullable();
            $table->longText('alamat')->nullable();
            $table->integer('jumlah_anggota_klasis')->nullable();
            $table->string('no_pendaftaran')->nullable();
            $table->string('masa_berlaku')->nullable();
            $table->string('akta_notaris')->nullable();
            $table->string('ketua')->nullable();
            $table->string('sekretaris')->nullable();
            $table->string('bendahara')->nullable();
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
        Schema::dropIfExists('m_sinode');
    }
};
