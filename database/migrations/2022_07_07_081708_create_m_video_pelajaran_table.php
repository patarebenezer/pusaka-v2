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
        Schema::create('m_video_pelajaran', function (Blueprint $table) {
            $table->id();
            $table->integer('agama_id');
            $table->string('jenjang');
            $table->string('judul');
            $table->string('video_url');
            $table->string('path_thumbnail')->nullable();
            $table->integer('status_publish');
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
        Schema::dropIfExists('m_video_pelajaran');
    }
};
