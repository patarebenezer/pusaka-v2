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
        Schema::create('m_panduan', function (Blueprint $table) {
            $table->id();
            $table->integer('jenis_panduan_id');
            $table->string('kode');
            $table->string('judul');
            $table->string('deskripsi')->nullable();
            $table->string('pdf_link');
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
        Schema::dropIfExists('m_panduan');
    }
};
