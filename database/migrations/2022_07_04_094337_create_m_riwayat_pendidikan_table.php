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
        Schema::create('m_riwayat_pendidikan', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('pendidik_id')->nullable();
            $table->string('jenjang')->nullable();
            $table->string('nama_lembaga')->nullable();
            $table->string('prodi')->nullable();
            $table->string('tahun_masuk')->nullable();
            $table->string('tahun_lulus')->nullable();
            $table->string('path_ijazah')->nullable();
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
        Schema::dropIfExists('m_riwayat_pendidikan');
    }
};
