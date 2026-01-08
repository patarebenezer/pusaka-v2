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
            $table->string('penyelenggara')->nullable()->after('ditjen_id');
            $table->integer('direktorat_id')->nullable()->change();
            $table->integer('ditjen_id')->nullable()->change();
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
