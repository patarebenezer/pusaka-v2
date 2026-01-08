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
        Schema::table('m_tempat_ibadah', function (Blueprint $table) {
            $table->unsignedBigInteger('user_id')->nullable()->index()->after('id');
            $table->unsignedBigInteger('satker_id')->nullable()->index()->after('user_id');
        });

        Schema::table('m_doa', function (Blueprint $table) {
            $table->unsignedBigInteger('user_id')->nullable()->index()->after('id');
            $table->unsignedBigInteger('satker_id')->nullable()->index()->after('user_id');
        });

        Schema::table('m_materi_keagamaan', function (Blueprint $table) {
            $table->unsignedBigInteger('user_id')->nullable()->index()->after('id');
            $table->unsignedBigInteger('satker_id')->nullable()->index()->after('user_id');
        });

        Schema::table('m_tokoh_agama', function (Blueprint $table) {
            $table->unsignedBigInteger('user_id')->nullable()->index()->after('id');
            $table->unsignedBigInteger('satker_id')->nullable()->index()->after('user_id');
        });

        Schema::table('m_ormas', function (Blueprint $table) {
            $table->unsignedBigInteger('user_id')->nullable()->index()->after('id');
            $table->unsignedBigInteger('satker_id')->nullable()->index()->after('user_id');
        });

        Schema::table('m_video_kerohanian', function (Blueprint $table) {
            $table->unsignedBigInteger('user_id')->nullable()->index()->after('id');
            $table->unsignedBigInteger('satker_id')->nullable()->index()->after('user_id');
        });

        Schema::table('m_panduan', function (Blueprint $table) {
            $table->unsignedBigInteger('user_id')->nullable()->index()->after('id');
            $table->unsignedBigInteger('satker_id')->nullable()->index()->after('user_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('m_tempat_ibadah', function (Blueprint $table) {
            $table->dropColumn(['user_id', 'satker_id']);
        });

        Schema::table('m_doa', function (Blueprint $table) {
            $table->dropColumn(['user_id', 'satker_id']);
        });

        Schema::table('m_materi_keagamaan', function (Blueprint $table) {
            $table->dropColumn(['user_id', 'satker_id']);
        });

        Schema::table('m_tokoh_agama', function (Blueprint $table) {
            $table->dropColumn(['user_id', 'satker_id']);
        });

        Schema::table('m_ormas', function (Blueprint $table) {
            $table->dropColumn(['user_id', 'satker_id']);
        });

        Schema::table('m_video_kerohanian', function (Blueprint $table) {
            $table->dropColumn(['user_id', 'satker_id']);
        });

        Schema::table('m_panduan', function (Blueprint $table) {
            $table->dropColumn(['user_id', 'satker_id']);
        });
    }
};
