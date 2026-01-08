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
        Schema::create('m_log_sync_simba_proposal', function (Blueprint $table) {
            $table->id();
            $table->string('nsm_atau_nspp');
            $table->string('status');
            $table->date('tgl_sync');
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
        Schema::dropIfExists('m_log_sync_simba_proposal');
    }
};
