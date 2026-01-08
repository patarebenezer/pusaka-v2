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
        Schema::table('m_registered', function (Blueprint $table) {
            $table->string('nik')->nullable()->change();
            $table->string('no_hp')->nullable()->change();
            $table->string('tanggal_lahir')->nullable()->change();
            $table->text('alamat')->nullable()->change();
            $table->integer('agama_id')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('m_registered', function (Blueprint $table) {
            //
        });
    }
};
