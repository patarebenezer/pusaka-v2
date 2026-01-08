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
        Schema::table('m_kua', function (Blueprint $table) {
            $table->dropColumn('kode_pos');
            $table->dropColumn('telepon');
            $table->dropColumn('fax');
            $table->dropColumn('email');
            $table->dropColumn('status_publish');

            $table->string('kode_kua');
            $table->string('nama_provinsi');
            $table->string('nama_kabupaten');
            $table->string('nama_kecamatan');
            $table->text('alamat')
                  ->nullable()->change();
            $table->integer('latitude')
                  ->nullable()
                  ->change();
            $table->integer('longitude')
                    ->nullable()
                    ->change();
            $table->time('jam_buka')
                    ->nullable();
            $table->time('jam_tutup')
                  ->nullable();
            $table->string('path_foto')
                  ->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('m_kua', function (Blueprint $table) {
            $table->string('kode_pos');
            $table->string('telepon');
            $table->string('fax')->nullable();
            $table->string('email');
            $table->string('status_publish');
            $table->dropColumn('kode_kua');
            $table->dropColumn('nama_provinsi');
            $table->dropColumn('nama_kabupaten');
            $table->dropColumn('nama_kecamatan');
            $table->dropColumn('jam_buka');
            $table->dropColumn('jam_tutup');
            $table->dropColumn('path_foto');
        });
    }
};

