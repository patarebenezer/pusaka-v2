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
        Schema::table('m_bantuan', function (Blueprint $table) {
            $table->integer('jenis_lembaga_id')->nullable()->change();
            $table->string('jenis')->nullable();
            $table->string('juknis_link')->nullable()->change();
            $table->string('target_penerima_bantuan')->nullable();
            $table->date('tanggal_pembukaan')->nullable();
            $table->date('tanggal_penutupan')->nullable();
            $table->integer('kuota_penerima')->nullable();
            $table->string('cakupan')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('m_bantuan', function (Blueprint $table) {
            //
        });
    }
};
