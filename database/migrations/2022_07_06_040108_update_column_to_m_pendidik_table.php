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
        Schema::table('m_pendidik', function (Blueprint $table) {
            $table->integer('lembaga_id')->nullable()->change();
            $table->string('nik')->nullable()->change();
            $table->renameColumn('nama','nama_lengkap')->nullable()->change();
            $table->string('jenis_kelamin')->nullable()->change();
            $table->date('tanggal_lahir')->nullable()->change();
            $table->string('tempat_lahir')->after('tanggal_lahir')->nullable();
            $table->string('alamat')->nullable()->change(); 
            $table->string('lokasi_mengajar')->nullable(); 
            $table->text('ustadz_profil_id')->after('lembaga_id')->nullable(); 
            $table->string('pp_nsm')->nullable(); 
            $table->string('nama_lembaga')->nullable(); 
            $table->string('no_hp')->nullable(); 
            $table->string('pendidikan_terakhir')->nullable(); 
            $table->string('no_sk_tmt')->nullable(); 
            $table->string('status')->nullable(); 
            $table->string('sertifikasi')->nullable(); 
            $table->string('email')->nullable(); 
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('m_pendidik', function (Blueprint $table) {
            //
        });
    }
};
