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
        Schema::table('m_beasiswa', function (Blueprint $table) {
            $table->longText('thumbnail')->change();
            $table->longText('registration_url')->change();
            $table->longText('file_url')->change();
        });

        Schema::table('m_bantuan', function (Blueprint $table) {
            $table->longText('thumbnail')->change();
            $table->longText('registration_url')->change();
            $table->longText('file_url')->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('m_beasiswa', function (Blueprint $table) {
            $table->string('thumbnail')->change();
            $table->string('registration_url')->change();
            $table->string('file_url')->change();
        });

        Schema::table('m_bantuan', function (Blueprint $table) {
            $table->string('thumbnail')->change();
            $table->string('registration_url')->change();
            $table->string('file_url')->change();
        });
    }
};
