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
        Schema::create('m_ppiu_travel', function (Blueprint $table) {
            $table->bigInteger('id')
                    ->unsigned()
                    ->primary();
            $table->string('nama_travel');
            $table->text('alamat');
            $table->string('telepon');
            $table->string('nama_direktur_utama');
            $table->string('nama_kontak_sa')
                    ->nullable();
            $table->string('email')
                    ->nullable();
            $table->string('no_sk');
            $table->string('tgl_sk')
                    ->nullable();
            $table->string('tanggal_sk')
                    ->nullable();
            $table->string('tanggal_berakhir_sk')
                    ->nullable();
            $table->string('status');
            $table->integer('provinsi');
            $table->integer('kabupaten');
            $table->string('nilai_angka')
                    ->nullable();
            $table->string('nilai_huruf')
                    ->nullable();
            $table->string('periode')
                    ->nullable();
            $table->string('nama_master')
                    ->nullable();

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
        Schema::dropIfExists('m_ppiu_travel');
    }
};
