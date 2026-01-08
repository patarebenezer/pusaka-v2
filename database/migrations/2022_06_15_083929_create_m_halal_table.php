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
        Schema::create('m_halal', function (Blueprint $table) {
            $table->id();
            $table->string('nama_pu')->nullable();
            $table->text('alamat_pu')->nullable();
            $table->string('kota_pu')->nullable();
            $table->string('prov_pu')->nullable();
            $table->string('kode_pos_pu')->nullable();
            $table->string('nama_jenis_produk')->nullable();
            $table->string('merek_dagang')->nullable();
            $table->integer('jml_produk')->nullable();
            $table->string('no_daftar')->nullable();
            $table->string('tgl_daftar')->nullable();
            $table->string('no_sert')->nullable();
            $table->string('tgl_sert')->nullable();
            $table->string('tgl_valid')->nullable();
            $table->string('sertifikat')->nullable();
            $table->string('nama_produk')->nullable();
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
        Schema::dropIfExists('m_halal');
    }
};
