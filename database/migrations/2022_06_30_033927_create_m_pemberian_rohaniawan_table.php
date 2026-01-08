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
        Schema::create('m_pemberian_rohaniawan', function (Blueprint $table) {
            $table->id();
            $table->string('lembaga_sponsor');
            $table->string('nama_rohaniwan')->nullable();
            $table->string('warga_negara')->nullable();
            $table->string('passport')->nullable();
            $table->string('no_kitas_visa')->nullable();
            $table->string('perihal_surat')->nullable();
            $table->string('no_tgl_surat')->nullable();
            $table->string('jabatan')->nullable();
            $table->string('keterangan')->nullable();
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
        Schema::dropIfExists('m_pemberian_rohaniawan');
    }
};
