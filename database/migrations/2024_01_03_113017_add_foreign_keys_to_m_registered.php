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
            $action = 'NO ACTION';

            $table
                ->foreign(['pendidikan_id'], 'm_registered_ibfk_1')
                ->references(['id'])
                ->on('m_pendidikan')
                ->onUpdate($action)
                ->onDelete($action);

            $table
                ->foreign(['profesi_id'], 'm_registered_ibfk_2')
                ->references(['id'])
                ->on('m_profesi')
                ->onUpdate($action)
                ->onDelete($action);

            $table
                ->foreign(['golongan_id'], 'm_registered_ibfk_3')
                ->references(['id'])
                ->on('m_golongan')
                ->onUpdate($action)
                ->onDelete($action);

            $table
                ->foreign(['pangkat_id'], 'm_registered_ibfk_4')
                ->references(['id'])
                ->on('m_pangkat')
                ->onUpdate($action)
                ->onDelete($action);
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
            $table->dropForeign('m_registered_ibfk_1');
            $table->dropForeign('m_registered_ibfk_2');
            $table->dropForeign('m_registered_ibfk_3');
            $table->dropForeign('m_registered_ibfk_4');
        });
    }
};
