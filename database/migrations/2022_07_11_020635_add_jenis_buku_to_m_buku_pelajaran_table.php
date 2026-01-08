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
        Schema::table('m_buku_pelajaran', function (Blueprint $table) {
            $table->enum('jenis_buku', ['Pelajaran', 'Umum'])->after('agama_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('m_buku_pelajaran', function (Blueprint $table) {
            $table->dropColumn('jenis_buku');
        });
    }
};
