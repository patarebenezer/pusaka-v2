<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class BukuPelajaran extends Model
{
    use HasFactory;

    protected $table = 'm_buku_pelajaran';

    public function agama()
    {
        return $this->belongsTo(Agama::class, 'agama_id');
    }
}
