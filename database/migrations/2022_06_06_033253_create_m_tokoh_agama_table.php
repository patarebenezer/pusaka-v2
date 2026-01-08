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
        Schema::create('m_tokoh_agama', function (Blueprint $table) {
            $table->id();
            $table->integer('jenis_tokoh_agama_id');
            $table->integer('agama_id');
            $table->integer('provinsi_id');
            $table->integer('kabupaten_id');
            $table->string('nik');
            $table->string('nama');
            $table->string('jenis_kelamin');
            $table->date('tanggal_lahir');
            $table->string('alamat');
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
        Schema::dropIfExists('m_tokoh_agama');
    }
};
