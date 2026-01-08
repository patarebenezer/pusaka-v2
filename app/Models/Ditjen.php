<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class Ditjen extends Model
{
    use HasFactory;

    protected $table = 'm_ditjen';

    public function agama()
    {
        return $this->belongsTo(Agama::class, 'agama_id');
    }
}
