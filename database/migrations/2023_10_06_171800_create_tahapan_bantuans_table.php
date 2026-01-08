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
        Schema::create('m_tahapan_bantuan', function (Blueprint $table) {
            $table->id();
            $table->string('nama')->nullable(false);
            $table->tinyInteger('status')->default(0);
            $table->bigInteger('satker_id');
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
        Schema::dropIfExists('m_tahapan_bantuan');
    }
};
