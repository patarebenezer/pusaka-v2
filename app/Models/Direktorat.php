<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class Direktorat extends Model
{
    use HasFactory;

    protected $table = 'm_direktorat';

    public function agama()
    {
        return $this->belongsTo(Agama::class, 'agama_id');
    }

    public function ditjen()
    {
        return $this->belongsTo(Ditjen::class, 'ditjen_id');
    }
}
