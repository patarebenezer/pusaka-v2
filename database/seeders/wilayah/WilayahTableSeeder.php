<?php

namespace Database\Seeders\wilayah;

use App\Models\m_kabupaten;
use App\Models\m_kecamatan;
use App\Models\m_kelurahan;
use App\Models\m_provinsi;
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
        m_provinsi::truncate();
        m_kabupaten::truncate();
        m_kecamatan::truncate();
        m_kelurahan::truncate();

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
