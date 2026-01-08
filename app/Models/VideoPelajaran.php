<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class VideoPelajaran extends Model
{
    use HasFactory;

    protected $table = 'm_video_pelajaran';

    public function agama()
    {
        return $this->belongsTo(Agama::class, 'agama_id');
    }

}
