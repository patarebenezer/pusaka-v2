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
        Schema::table('m_pegawai', function (Blueprint $table) {
            $table->integer('ditjen_id')->nullable(true)->change();
            $table->integer('direktorat_id')->nullable(true)->change();
            $table->string('nip');
            $table->string('nip_lama')->nullable(true);
            $table->string('nama');
            $table->string('jabatan')->nullable(true);
            $table->string('full_jabatan')->nullable(true);
            $table->string('pangkat')->nullable(true);
            $table->string('golongan')->nullable(true);
            $table->string('kode_satker_1')->nullable(true);
            $table->string('satker_1')->nullable(true);
            $table->string('kode_satker_2')->nullable(true);
            $table->string('satker_2')->nullable(true);
            $table->string('kode_satker_3')->nullable(true);
            $table->string('satker_3')->nullable(true);
            $table->string('kode_satker_4')->nullable(true);
            $table->string('satker_4')->nullable(true);
            $table->string('kode_satker_5')->nullable(true);
            $table->string('satker_5')->nullable(true);
            $table->string('no_hp')->nullable(true);
            $table->string('email')->nullable(true);
            $table->string('satket_kelola')->nullable(true);
            $table->string('photo_url')->nullable(true);

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('m_pegawai', function (Blueprint $table) {
            $table->integer('ditjen_id')->nullable(false)->change();
            $table->integer('direktorat_id')->nullable(false)->change();
            $table->dropColumn('nip');
            $table->dropColumn('nip_lama');
            $table->dropColumn('nama');
            $table->dropColumn('jabatan');
            $table->dropColumn('full_jabatan');
            $table->dropColumn('pangkat');
            $table->dropColumn('golongan');
            $table->dropColumn('kode_satker_1');
            $table->dropColumn('satker_1');
            $table->dropColumn('kode_satker_2');
            $table->dropColumn('satker_2');
            $table->dropColumn('kode_satker_3');
            $table->dropColumn('satker_3');
            $table->dropColumn('kode_satker_4');
            $table->dropColumn('satker_4');
            $table->dropColumn('kode_satker_5');
            $table->dropColumn('satker_5');
            $table->dropColumn('no_hp');
            $table->dropColumn('email');
            $table->dropColumn('satket_kelola');
            $table->dropColumn('photo_url');
        });
    }
};
