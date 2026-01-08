<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class JenisPanduan extends Model
{
    use HasFactory;
        
    protected $table = 'm_jenis_panduan';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'agama_id',
        'jenis_panduan',
    ];

    public function agama()
    {
        return $this->belongsTo(Agama::class, 'agama_id')->withDefault();
    }
}
