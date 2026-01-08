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
        Schema::create('ref_kategori_bantuan', function (Blueprint $table) {
            $table->id();
            $table->string('kategori_bantuan')->nullable();
            $table->string('jenis_lembaga_id')->nullable();
            $table->string('tahun')->nullable();
            $table->integer('kuota')->nullable();
            $table->bigInteger('pagu_total')->nullable();
            $table->bigInteger('pagu_per_lembaga')->nullable();
            $table->string('status_publish')->nullable();
            $table->string('tanggal_pengumuman')->nullable();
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
        Schema::dropIfExists('ref_kategori_bantuan');
    }
};
