<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class JenisTokohAgama extends Model
{
    use HasFactory;

    protected $table = 'm_jenis_tokoh_agama';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'agama_id',
        'jenis_tokoh_agama',
    ];

    public function agama()
    {
        return $this->belongsTo(Agama::class, 'agama_id')->withDefault();
    }
}
