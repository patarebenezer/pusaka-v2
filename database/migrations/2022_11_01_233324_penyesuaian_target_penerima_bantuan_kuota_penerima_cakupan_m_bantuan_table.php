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
            $table->text('target_penerima_bantuan')->nullable()->change();
            $table->string('kuota_penerima')->nullable()->change();
            $table->text('cakupan')->nullable()->change();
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
