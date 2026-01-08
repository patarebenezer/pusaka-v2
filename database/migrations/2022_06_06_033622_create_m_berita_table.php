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
        Schema::create('m_berita', function (Blueprint $table) {
            $table->id();
            $table->integer('kategori_berita_id');
            $table->string('judul');
            $table->string('deskripsi_pendek');
            $table->text('konten');
            $table->string('path_gambar');
            $table->datetime('tanggal_publish');
            $table->string('penulis');
            $table->integer('user_id');
            $table->enum('status', ['pending', 'publish', 'unpublish']);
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
        Schema::dropIfExists('m_berita');
    }
};
