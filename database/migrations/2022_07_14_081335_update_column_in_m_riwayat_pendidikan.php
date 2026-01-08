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
        Schema::table('m_riwayat_pendidikan', function (Blueprint $table) {
            $table->renameColumn('jenjang', 'jenjang_id');
            $table->text('path_ijazah')->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('m_riwayat_pendidikan', function (Blueprint $table) {
            //
        });
    }
};
