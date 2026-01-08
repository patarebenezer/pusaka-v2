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
        Schema::create('m_jenjang', function (Blueprint $table) {
            $table->id();
            $table->string('desc')->nullable();
            $table->string('jenjang')->nullable();
            $table->integer('urutan')->nullable();
            $table->integer('jenis_lembaga_id')->nullable();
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
        Schema::dropIfExists('m_jenjang');
    }
};
