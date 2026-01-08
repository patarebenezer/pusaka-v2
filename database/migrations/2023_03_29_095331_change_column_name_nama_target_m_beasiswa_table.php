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
        Schema::table('m_beasiswa', function (Blueprint $table) {
            $table->renameColumn('nama_bantuan', 'nama_beasiswa');
            $table->renameColumn('target_penerima_bantuan', 'target_penerima_beasiswa');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('m_beasiswa', function (Blueprint $table) {
            $table->renameColumn('nama_beasiswa', 'nama_bantuan');
            $table->renameColumn('target_penerima_beasiswa', 'target_penerima_bantuan');
        });
    }
};
