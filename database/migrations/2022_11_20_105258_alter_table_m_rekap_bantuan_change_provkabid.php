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
        Schema::table('m_rekap_bantuan', function (Blueprint $table) {
            $table->integer('provinsi_id')->nullable()->change();
            $table->integer('kabupaten_id')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('m_rekap_bantuan', function (Blueprint $table) {
            //
        });
    }
};
