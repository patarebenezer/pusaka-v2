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
        Schema::table('pelatihans', function (Blueprint $table) {
            $table->integer('kuota')->nullable(true)->change();
        });
    }
    
    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('pelatihans', function (Blueprint $table) {
            $table->integer('kuota')->nullable(false)->default(0)->change();
        });
    }
};
