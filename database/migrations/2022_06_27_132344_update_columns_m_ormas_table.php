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
        Schema::table('m_ormas', function (Blueprint $table) {
            $table->integer('provinsi_id')->nullable(true)->change();
            $table->integer('kabupaten_id')->nullable(true)->change();
            $table->longText('alamat')->nullable(true)->change();
            $table->string('kode_pos')->nullable(true)->change();
            $table->string('email')->nullable(true)->change();
            $table->string('telepon')->nullable(true)->change();
            $table->string('latitude')->nullable(true)->change();
            $table->string('longitude')->nullable(true)->change();
        });
    }
    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
    Schema::table('m_ormas', function (Blueprint $table) {
        $table->integer('provinsi_id')->nullable(false)->change();
        $table->integer('kabupaten_id')->nullable(false)->change();
        $table->string('alamat')->nullable(false)->change();
        $table->string('kode_pos')->nullable(false)->change();
        $table->string('email')->nullable(false)->change();
        $table->string('latitude')->nullable(false)->change();
        $table->string('longitude')->nullable(false)->change();
    });
    }
};
