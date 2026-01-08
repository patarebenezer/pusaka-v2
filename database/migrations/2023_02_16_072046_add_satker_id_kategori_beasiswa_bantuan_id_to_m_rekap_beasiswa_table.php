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
        Schema::table('m_rekap_beasiswa', function (Blueprint $table) {
            $table->integer('satker_id')->nullable();
            $table->integer('kategori_beasiswa_bantuan_id')->nullable();
            $table->integer('status_publish')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('m_rekap_beasiswa', function (Blueprint $table) {
            //
        });
    }
};
