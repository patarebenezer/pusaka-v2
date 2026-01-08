<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class KalenderAgama extends Model
{
    use HasFactory;

    protected $table = 'm_kalender_agama';

    public function agama()
    {
        return $this->belongsTo(Agama::class, 'agama_id');
    }

}
