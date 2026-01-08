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
        Schema::table('m_tempat_ibadah', function (Blueprint $table) {
            $table->integer('jenis_tempat_ibadah_id')->before('agama_id');
            $table->string('alamat')->nullable(true)->change();
            $table->string('telepon')->nullable(true)->change();
            $table->string('kode_pos')->nullable(true)->change();
            $table->string('fax')->nullable(true)->change();
            $table->string('email')->nullable(true)->change();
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
        Schema::table('m_tempat_ibadah', function (Blueprint $table) {
            $table->dropColumn('jenis_tempat_ibadah_id');
            $table->string('alamat')->nullable(false)->change();
            $table->string('telepon')->nullable(false)->change();
            $table->string('kode_pos')->nullable(false)->change();
            $table->string('fax')->nullable(false)->change();
            $table->string('email')->nullable(false)->change();
            $table->string('latitude')->nullable(false)->change();
            $table->string('longitude')->nullable(false)->change();
        });
    }
};
