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
            $table->string('tempat_lahir')->nullable()->after('no_hp');
            $table->string('jenis_kelamin')->nullable()->after('nama_lengkap');
            $table->string('disabilitas')->nullable()->after('agama_id');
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
            $table->dropColumn('tempat_lahir');
            $table->dropColumn('jenis_kelamin');
            $table->dropColumn('disabilitas');
        });
    }
};
