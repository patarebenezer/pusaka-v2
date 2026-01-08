<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class Jenjang extends Model
{
    use HasFactory;
    protected $table = 'm_jenjang';

    public function jenisLembaga()
    {
        return $this->belongsTo(JenisLembaga::class, 'jenis_lembaga_id');
    }
}

