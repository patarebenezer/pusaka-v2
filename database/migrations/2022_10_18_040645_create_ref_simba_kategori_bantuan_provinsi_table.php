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
        Schema::create('ref_simba_kategori_bantuan_provinsi', function (Blueprint $table) {
            $table->id();
            $table->integer('kategori_bantuan_id')->nullable();
            $table->integer('provinsi_id')->nullable();
            $table->integer('kuota')->nullable();
            $table->date('tanggal_pengumuman')->nullable();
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
        Schema::dropIfExists('ref_simba_kategori_bantuan_provinsi');
    }
};
