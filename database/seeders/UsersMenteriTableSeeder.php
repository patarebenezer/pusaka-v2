<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;

class UsersMenteriTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        User::create([
            'akun' => 'menteri', 
            'email' => 'menteri@gmail.com', 
            'password' => bcrypt('000000'), 
            'level' => 'menteri', 
         ]);
    }
}
