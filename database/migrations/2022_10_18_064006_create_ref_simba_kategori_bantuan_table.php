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
        Schema::create('ref_simba_kategori_bantuan', function (Blueprint $table) {
            $table->id();
            $table->string('kategori_bantuan')->nullable();
            $table->string('jenis_lembaga_id')->nullable();
            $table->string('nama_jenis_lembaga')->nullable();
            $table->integer('kuota')->nullable();
            $table->double('pagu_total')->nullable();
            $table->double('pagu_per_lembaga')->nullable();
            $table->string('tanggal_buka')->nullable();
            $table->string('tanggal_tutup')->nullable();
            $table->string('pencairan_di')->nullable();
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
        Schema::dropIfExists('ref_simba_kategori_bantuan');
    }
};
