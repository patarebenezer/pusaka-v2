<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class JenisLembaga extends Model
{
    use HasFactory;

    protected $table = 'm_jenis_lembaga';

    public function agama()
    {
        return $this->belongsTo(Agama::class, 'agama_id');
    }

    public function siswa()
    {
        return $this->hasManyThrough(Siswa::class,Lembaga::class);
    }
    public function lembaga()
    {
        return $this->hasMany(Lembaga::class);
    }
}
