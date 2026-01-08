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
            $table->string('website')->nullable();
            $table->string('topografi_id')->nullable();
            $table->string('lokasi_geografi_id')->nullable();
            $table->renameColumn('akreditasi','akreditasi_id');
            $table->renameColumn('potensi_ekonomi','potensi_ekonomi_id');
            $table->renameColumn('potensi_keagamaan','potensi_keagamaan_id');
            $table->renameColumn('provider_internet','provider_internet_id');
            $table->renameColumn('sumber_listrik','sumber_listrik_id');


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
