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
        Schema::table('m_tokoh_agama', function (Blueprint $table) {
            $table->integer('provinsi_id')->nullable(true)->change();
            $table->integer('kabupaten_id')->nullable(true)->change();
            $table->string('nik')->nullable(true)->change();
            $table->string('nama')->nullable(true)->change();
            $table->string('jenis_kelamin')->nullable(true)->change();
            $table->date('tanggal_lahir')->nullable(true)->change();
            $table->string('alamat')->nullable(true)->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('m_tokoh_agama', function (Blueprint $table) {
            $table->integer('provinsi_id')->nullable(false)->change();
            $table->integer('kabupaten_id')->nullable(false)->change();
            $table->string('nik')->nullable(false)->change();
            $table->string('nama')->nullable(false)->change();
            $table->string('jenis_kelamin')->nullable(false)->change();
            $table->date('tanggal_lahir')->nullable(false)->change();
            $table->string('alamat')->nullable(false)->change();
        });
    }
};
