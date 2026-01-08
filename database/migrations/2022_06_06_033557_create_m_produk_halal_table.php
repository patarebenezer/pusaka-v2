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
        Schema::create('m_produk_halal', function (Blueprint $table) {
            $table->id();
            $table->integer('jenis_produk_halal_id');
            $table->string('nama_produk');
            $table->string('nomor_sertifikat');
            $table->string('link_sertifikat');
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
        Schema::dropIfExists('m_produk_halal');
    }
};
