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
        Schema::table('m_menu_publik_mobile', function (Blueprint $table) {
            $table->unsignedBigInteger('kategori_layanan_id')->nullable()->index();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('m_menu_publik_mobile', function (Blueprint $table) {
            $table->dropColumn('kategori_layanan_id');
        });
    }
};
