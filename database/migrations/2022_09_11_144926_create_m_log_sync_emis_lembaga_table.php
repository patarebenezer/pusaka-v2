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
        Schema::create('m_log_sync_emis_lembaga', function (Blueprint $table) {
            $table->id();
            $table->integer('kabupaten_id');
            $table->boolean('status');
            $table->date('tgl_sync');
            $table->string('jenis_lembaga');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('m_log_sync_emis_lembaga');
    }
};
