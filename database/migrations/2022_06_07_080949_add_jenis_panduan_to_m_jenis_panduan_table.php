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
        Schema::table('m_jenis_panduan', function (Blueprint $table) {
            $table->string('jenis_panduan')->after('agama_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('m_jenis_panduan', function (Blueprint $table) {
            $table->dropColumn('jenis_panduan');
        });
    }
};
