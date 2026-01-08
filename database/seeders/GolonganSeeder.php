<?php

namespace Database\Seeders;

use App\Models\Golongan;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class GolonganSeeder extends Seeder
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
                'nama_golongan' => "Golongan I",
            ],
            [
                'nama_golongan' => 'Golongan II',
            ],
            [
                'nama_golongan' => 'Golongan III',
            ],
            [
                'nama_golongan' => 'Golongan IV',
            ]
        ]);

        $listEducation->map(function ($data) {
            $nama_golongan = $data['nama_golongan'];

            Golongan::query()
                ->updateOrCreate(compact('nama_golongan'), compact('nama_golongan'));
        });
    }
}
