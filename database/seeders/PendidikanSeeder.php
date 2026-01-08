<?php

namespace Database\Seeders;

use App\Models\Pendidikan;
use Illuminate\Database\Seeder;

class PendidikanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $listEducation = collect([
            [
                'nama_pendidikan' => "TIDAK / BELUM SEKOLAH",
            ],
            [
                'nama_pendidikan' => "TAMAT SD / SEDERAJAT",
            ],
            [
                'nama_pendidikan' => "SLTA / SEDERAJAT",
            ],
            [
                'nama_pendidikan' => "SLTP/SEDERAJAT",
            ],
            [
                'nama_pendidikan' => "BELUM TAMAT SD/SEDERAJAT",
            ],
            [
                'nama_pendidikan' => "DIPLOMA IV/ STRATA I",
            ],
            [
                'nama_pendidikan' => "DIPLOMA I / II",
            ],
            [
                'nama_pendidikan' => "AKADEMI/ DIPLOMA III/S. MUDA",
            ],
            [
                'nama_pendidikan' => "STRATA II",
            ],
            [
                'nama_pendidikan' => "STRATA III",
            ]
        ]);

        $listEducation->map(function ($data) {
            $nama_pendidikan = $data['nama_pendidikan'];

            Pendidikan::query()
                ->updateOrCreate(compact('nama_pendidikan'), compact('nama_pendidikan'));
        });
    }
}
