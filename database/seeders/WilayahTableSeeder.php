<?php

namespace Database\Seeders;

use App\Models\Kabupaten;
use App\Models\Kecamatan;
use App\Models\Kelurahan;
use App\Models\Provinsi;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class WilayahTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Provinsi::truncate();
        Kabupaten::truncate();
        Kecamatan::truncate();
        Kelurahan::truncate();

        \Eloquent::unguard();

        $province = 'database/seeders/wilayah/province.sql';
        $city = 'database/seeders/wilayah/city.sql';
        $district = 'database/seeders/wilayah/district.sql';
        $village = 'database/seeders/wilayah/village.sql';

        DB::unprepared(file_get_contents($province));
        DB::unprepared(file_get_contents($city));
        DB::unprepared(file_get_contents($district));
        DB::unprepared(file_get_contents($village));
    }
}
