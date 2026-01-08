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
        Schema::create('m_pangkat', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('golongan_id')->index('golongan_id');
            $table->string('nama_pangkat');
            $table->string('level_jabatan');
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
        Schema::dropIfExists('m_pangkat');
    }
};
