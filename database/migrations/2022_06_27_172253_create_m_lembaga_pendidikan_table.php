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
        Schema::create('m_lembaga_pendidikan', function (Blueprint $table) {
            $table->id();
            $table->integer('agama_id');
            $table->integer('provinsi_id')->nullable();
            $table->integer('kabupaten_id')->nullable();
            $table->string('nama_lembaga');
            $table->string('jenjang_pendidikan')->nullable();
            $table->string('npsn')->nullable();
            $table->longText('alamat')->nullable();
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
        Schema::dropIfExists('m_lembaga_pendidikan');
    }
};
