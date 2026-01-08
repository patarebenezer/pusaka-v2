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
            $table->renameColumn('bantuan_id', 'beasiswa_id');
            $table->renameColumn('total', 'jumlah');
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
            $table->renameColumn('beasiswa_id', 'bantuan_id');
            $table->renameColumn('jumlah', 'total');
        });
    }
};
