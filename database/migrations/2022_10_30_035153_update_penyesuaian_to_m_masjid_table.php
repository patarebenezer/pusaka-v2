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
        Schema::table('m_masjid', function (Blueprint $table) {
            $table->string('luas_tanah')->nullable()->after('path_foto');
            $table->string('luas_bangunan')->nullable()->after('luas_tanah');
            $table->string('daya_tampung_jamaah')->nullable()->after('luas_bangunan');
            $table->string('status_tanah')->nullable()->after('daya_tampung_jamaah');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('m_masjid', function (Blueprint $table) {
            //
        });
    }
};
