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
            $table->renameColumn('nama_masjid', 'nama_rumah_ibadah')->nullable();
            $table->string('agama')->nullable();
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
            $table->renameColumn('nama_rumah_ibadah', 'nama_masjid')->nullable();
            $table->dropColumn('agama');
        });
    }
};
