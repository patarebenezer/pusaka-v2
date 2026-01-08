<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Ditjen;
use App\Models\Direktorat;
use App\Models\User;

class DirektoratTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $ditjen1 = Ditjen::create([
            'agama_id' => '1', 
            'nama_ditjen' => 'Direktorat Jenderal Pendidikan Islam'
        ]);

        $direktorat1 = Direktorat::create([
            'agama_id' => '1', 
            'ditjen_id' => $ditjen1->id, 
            'nama_direktorat' => 'Sekretaris Ditjen'
        ]);

        User::create([
            'akun' => 'Sekretaris Ditjen', 
            'email' => 'sekretarisdirjen_diktis@gmail.com', 
            'password' => bcrypt('000000'), 
            'direktorat_id'=> $direktorat1->id ,
            'level' => 'direktorat'
         ]);
    }
}
