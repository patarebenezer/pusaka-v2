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
        Schema::create('m_pihk', function (Blueprint $table) {
            $table->id();
            $table->string('kode_pihk');
            $table->string('nama_pihk');
            $table->string('nama_direktur');
            $table->string('status_pihk');
            $table->string('nomor_telepon');
            $table->string('tanggal_sk');
            $table->string('nilai_akreditasi');
            $table->string('nomor_sk');
            $table->string('email');
            $table->text('alamat')->nullable();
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
        Schema::dropIfExists('m_pihk');
    }
};
