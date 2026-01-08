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
        Schema::create('m_prodi', function (Blueprint $table) {
            $table->id();
            $table->integer('lembaga_id');
            $table->string('kode');
            $table->string('nama_prodi');
            $table->string('jenjang');
            $table->string('akreditasi');
            $table->integer('jml_pendidik');
            $table->integer('jml_siswa');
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
        Schema::dropIfExists('m_prodi');
    }
};
