<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\JenisLembaga;

class JenisLembagaTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $data = [
            [
                'agama_id' => 1,
                'jenis_lembaga' => 'PP'
            ],
            [
                'agama_id' => 1,
                'jenis_lembaga' => 'PDF'
            ],
            [
                'agama_id' => 1,
                'jenis_lembaga' => 'SPM'
            ],
            [
                'agama_id' => 1,
                'jenis_lembaga' => "Ma'had Aly"
            ],
            [
                'agama_id' => 1,
                'jenis_lembaga' => 'LPQ'
            ],
            [
                'agama_id' => 1,
                'jenis_lembaga' => 'MDT'
            ],
            [
                'agama_id' => 1,
                'jenis_lembaga' => 'PKPPS'
            ],
        ];
        foreach ($data as $key => $value) {
            JenisLembaga::create([
                'agama_id' => $value['agama_id'],
                'jenis_lembaga' => $value['jenis_lembaga'],
            ]);
        }
    }
}
