<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class JenisDoa extends Model
{
    use HasFactory;
    
    protected $table = 'm_jenis_doa';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'agama_id',
        'jenis_doa',
    ];

    public function agama()
    {
        return $this->belongsTo(Agama::class, 'agama_id')->withDefault();
    }
    
}
