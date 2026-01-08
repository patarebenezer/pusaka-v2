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
        Schema::create('m_bantuan_pontren', function (Blueprint $table) {
            $table->id();
            $table->integer('lembaga_id')->nullable();
            $table->integer('kategori_bantuan_id')->nullable();
            $table->string('tahun')->nullable();
            $table->string('sasaran')->nullable();
            $table->date('tgl_buka_tahap')->nullable();
            $table->date('tgl_tutup_tahap')->nullable();
            $table->string('nama_tahap')->nullable();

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
        Schema::dropIfExists('m_bantuan_pontren');
    }
};
