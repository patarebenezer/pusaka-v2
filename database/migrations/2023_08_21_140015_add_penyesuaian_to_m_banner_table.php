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
        Schema::table('m_banner', function (Blueprint $table) {
            $table->string('type_action')->nullable()->after('link');
            $table->string('path_file')->nullable()->after('type_action');
            // $table->dropColumn('jenis');
            // $table->dropColumn('jenis_lembaga_id');
            // $table->dropColumn('direktorat_id');
            // $table->dropColumn('ditjen_id');
            // $table->dropColumn('penyelenggara');
            // $table->dropColumn('agama_id');
            // $table->dropColumn('tahun');
            // $table->dropColumn('nama_bantuan');
            // $table->dropColumn('juknis_link');
            // $table->dropColumn('target_penerima_bantuan');
            // $table->dropColumn('tanggal_pembukaan');
            // $table->dropColumn('tanggal_penutupan');
            // $table->dropColumn('kuota_penerima');
            // $table->dropColumn('cakupan');
            // $table->dropColumn('thumbnail');

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('m_banner', function (Blueprint $table) {
            $table->dropColumn('type_action');
            $table->dropColumn('path_file');
        });
    }
};
