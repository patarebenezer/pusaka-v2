<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class PemberianRohaniawan extends Model
{
    use HasFactory;

    protected $table = 'm_pemberian_rohaniawan';

    public function agama()
    {
        return $this->belongsTo(Agama::class, 'agama_id');
    }
}
