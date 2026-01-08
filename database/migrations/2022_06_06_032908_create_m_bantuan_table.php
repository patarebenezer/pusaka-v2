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
        Schema::create('m_bantuan', function (Blueprint $table) {
            $table->id();
            $table->integer('jenis_lembaga_id');
            $table->integer('direktorat_id');
            $table->integer('ditjen_id');
            $table->integer('agama_id');
            $table->string('tahun');
            $table->string('nama_bantuan');
            $table->string('juknis_link');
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
        Schema::dropIfExists('m_bantuan');
    }
};
