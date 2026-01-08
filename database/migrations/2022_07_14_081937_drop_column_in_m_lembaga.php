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
            $table->dropColumn('jml_pendidik');
            $table->dropColumn('jml_siswa');
            $table->dropColumn('jml_siswa_mukim');
            $table->dropColumn('jml_siswa_tidak_mukim');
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
