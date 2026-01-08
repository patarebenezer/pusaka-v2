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
        Schema::table('m_lembaga', function (Blueprint $table) {
            $table->text('lembaga_profile_id')->after('jenis_lembaga_id');
            $table->integer('jenjang_id')->after('lembaga_profile_id')->nullable();
            $table->string('nsm')->after('npsn')->nullable(); 
            $table->string('tahun_h')->after('tanggal_sk_lembaga')->nullable();
            $table->string('tahun_m')->after('tahun_h')->nullable();
            $table->string('kec_id')->after('kabupaten_id')->nullable();
            $table->string('rt')->after('alamat')->nullable();
            $table->string('rw')->after('rt')->nullable();
            $table->renameColumn('potensi_keagmaan','potensi_keagamaan');

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('m_lembaga', function (Blueprint $table) {
            //
        });
    }
};
