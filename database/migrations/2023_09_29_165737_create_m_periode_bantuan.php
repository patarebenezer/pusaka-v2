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
        Schema::create('m_periode_bantuan', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->text('nama')->nullable(false);
            $table->string('tahun', 4)->nullable(false);
            $table->date('tgl_mulai', 4)->nullable();
            $table->date('tgl_selesai')->nullable();
            $table->unsignedTinyInteger('is_published')->default(0);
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
        Schema::dropIfExists('m_periode_bantuan');
    }
};
