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
            $table->string('nip')->nullable()->after('nik');
            $table->boolean('is_asn')->nullable()->after('disabilitas');
            $table->unsignedBigInteger('pendidikan_id')->nullable()->index('pendidikan_id')->after('id');
            $table->unsignedBigInteger('profesi_id')->nullable()->index('profesi_id')->after('pendidikan_id');
            $table->unsignedBigInteger('golongan_id')->nullable()->index('golongan_id')->after('profesi_id');
            $table->unsignedBigInteger('pangkat_id')->nullable()->index('pangkat_id')->after('golongan_id');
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
            $table->dropColumn(['nip', 'is_asn']);
            $table->dropColumn(['pendidikan_id', 'profesi_id', 'golongan_id', 'pangkat_id', 'level_jabatan_id']);
        });
    }
};
