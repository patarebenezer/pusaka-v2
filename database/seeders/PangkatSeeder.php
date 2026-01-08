<?php

namespace Database\Seeders;

use App\Models\Pangkat;
use Illuminate\Database\Seeder;

class PangkatSeeder extends Seeder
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
                'golongan_id' => 1,
                'nama_pangkat' => 'Golongan Ia',
                'level_jabatan' => 'Juru Muda'
            ],
            [
                'golongan_id' => 1,
                'nama_pangkat' => 'Golongan Ib',
                'level_jabatan' => 'Juru Muda Tingkat I'
            ],
            [
                'golongan_id' => 1,
                'nama_pangkat' => 'Golongan Ic',
                'level_jabatan' => 'Juru'
            ],
            [
                'golongan_id' => 1,
                'nama_pangkat' => 'Golongan Id',
                'level_jabatan' => 'Juru Tingkat'
            ],
            [
                'golongan_id' => 2,
                'nama_pangkat' => 'Golongan IIa',
                'level_jabatan' => 'Pengatur Muda'
            ],
            [
                'golongan_id' => 2,
                'nama_pangkat' => 'Golongan IIb',
                'level_jabatan' => 'Pengatur Muda Tingkat I'
            ],
            [
                'golongan_id' => 2,
                'nama_pangkat' => 'Golongan IIc',
                'level_jabatan' => 'Pengatur'
            ],
            [
                'golongan_id' => 2,
                'nama_pangkat' => 'Golongan IId',
                'level_jabatan' => 'Pengatur Tingkat I'
            ],
            [
                'golongan_id' => 3,
                'nama_pangkat' => 'Golongan IIIa',
                'level_jabatan' => 'Penata Muda'
            ],
            [
                'golongan_id' => 3,
                'nama_pangkat' => 'Golongan IIIb',
                'level_jabatan' => 'Penata Muda Tingkat I'
            ],
            [
                'golongan_id' => 3,
                'nama_pangkat' => 'Golongan IIIc',
                'level_jabatan' => 'Penata'
            ],
            [
                'golongan_id' => 3,
                'nama_pangkat' => 'Golongan IIId',
                'level_jabatan' => 'Penata Tingkat I'
            ],
            [
                'golongan_id' => 4,
                'nama_pangkat' => 'Golongan IVa',
                'level_jabatan' => 'Pembina'
            ],
            [
                'golongan_id' => 4,
                'nama_pangkat' => 'Golongan IVb',
                'level_jabatan' => 'Pembina Tingkat I'
            ],
            [
                'golongan_id' => 4,
                'nama_pangkat' => 'Golongan IVc',
                'level_jabatan' => 'Pembina Muda'
            ],
            [
                'golongan_id' => 4,
                'nama_pangkat' => 'Golongan IVd',
                'level_jabatan' => 'Pembina Madya'
            ],
            [
                'golongan_id' => 4,
                'nama_pangkat' => 'Golongan IVe',
                'level_jabatan' => 'Pembina Utama'
            ],
        ]);

        $listEducation->map(function ($data) {
            $golongan_id = $data['golongan_id'];
            $nama_pangkat = $data['nama_pangkat'];
            $level_jabatan = $data['level_jabatan'];

            Pangkat::query()
                ->updateOrCreate(compact('golongan_id', 'nama_pangkat', 'level_jabatan'), compact('golongan_id', 'nama_pangkat', 'level_jabatan'));
        });
    }
}
