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
        Schema::create('m_tempat_ibadah', function (Blueprint $table) {
            $table->id();
            $table->integer('agama_id');
            $table->integer('provinsi_id');
            $table->integer('kabupaten_id');
            $table->string('nama_tempat_ibadah');
            $table->string('alamat');
            $table->string('telepon');
            $table->string('kode_pos');
            $table->string('fax');
            $table->string('email');
            $table->string('latitude');
            $table->string('longitude');
            $table->integer('status_publish');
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
        Schema::dropIfExists('m_tempat_ibadah');
    }
};
