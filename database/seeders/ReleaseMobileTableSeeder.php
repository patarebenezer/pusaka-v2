<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\ReleaseMobile;

class ReleaseMobileTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        ReleaseMobile::create([
            'id' => 1, 
            'build_release_android' => 18, 
            'build_release_ios' => 16
         ]);
    }
}